// Flashing over USB with the bootloader built into STM32 chips (DfuSe protocol, ST application note AN3156)
const DNLOAD = 1, UPLOAD = 2, GETSTATUS = 3, CLRSTATUS = 4, ABORT = 6;
const IDLE = 2, BUSY = 4, ERROR = 10;
export const FLASH_START = 0x08000000, FLASH_SIZE = 128 * 1024, PAGE = 2048; // STM32F072xB

export class Dfuse {
    constructor(device) {
        this.device = device;
    }

    async open() {
        await this.device.open();
        if (!this.device.configuration) await this.device.selectConfiguration(1);
        await this.device.claimInterface(0);
        await this.device.selectAlternateInterface(0, 0); // 0 = internal flash
        await this.idle();
    }

    setup(request, value) {
        return { requestType: 'class', recipient: 'interface', request, value, index: 0 };
    }

    async out(request, value = 0, data = new Uint8Array()) {
        const result = await this.device.controlTransferOut(this.setup(request, value), data);
        if (result.status !== 'ok') throw new Error('USB transfer failed: ' + result.status);
    }

    async in(request, value, length) {
        const result = await this.device.controlTransferIn(this.setup(request, value), length);
        if (result.status !== 'ok') throw new Error('USB transfer failed: ' + result.status);
        return new Uint8Array(result.data.buffer, result.data.byteOffset, result.data.byteLength);
    }

    async status() {
        const s = await this.in(GETSTATUS, 0, 6);
        if (s.length < 6) throw new Error('Incomplete status from the bootloader');
        return { error: s[0], wait: s[1] | s[2] << 8 | s[3] << 16, state: s[4] };
    }

    // Back to idle, also after an earlier failed attempt
    async idle() {
        const { state } = await this.status();
        if (state === ERROR) await this.out(CLRSTATUS);
        else if (state !== IDLE) await this.out(ABORT);
        if ((await this.status()).state !== IDLE) throw new Error('The bootloader is not ready');
    }

    // Sends data and waits until the chip has processed it
    async download(block, data) {
        await this.out(DNLOAD, block, data);
        let s;
        do {
            s = await this.status();
            if (s.state === ERROR || s.error) throw new Error('The bootloader reported error ' + s.error);
            await new Promise(done => setTimeout(done, s.state === BUSY ? s.wait : 0));
        } while (s.state === BUSY);
    }

    command(code, address) {
        return this.download(0, new Uint8Array([code, address, address >> 8, address >> 16, address >> 24]));
    }

    // Block 2 is always "at the current address", so every page sets the address first
    async read(size, progress) {
        const data = new Uint8Array(size);
        for (let pos = 0; pos < size; pos += PAGE) {
            await this.command(0x21, FLASH_START + pos);
            await this.idle();
            const page = await this.in(UPLOAD, 2, PAGE);
            if (page.length !== PAGE) throw new Error('Incomplete read from the chip');
            data.set(page.subarray(0, size - pos), pos);
            await this.idle();
            progress(Math.min(pos + PAGE, size) / size);
        }
        return data;
    }

    async write(data, progress) {
        for (let pos = 0; pos < data.length; pos += PAGE) {
            const page = new Uint8Array(PAGE).fill(0xff);
            page.set(data.subarray(pos, pos + PAGE));
            await this.command(0x41, FLASH_START + pos); // erase this page
            await this.command(0x21, FLASH_START + pos);
            await this.download(2, page);
            progress(Math.min(pos + PAGE, data.length) / data.length);
        }
        await this.idle();
    }

    // Starts the new firmware. The tuner drops off USB here, so errors after the request are expected.
    async leave() {
        await this.command(0x21, FLASH_START);
        await this.out(DNLOAD);
        await this.status().catch(() => {});
    }
}
