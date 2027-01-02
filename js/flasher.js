// Wizard in projects/web-flasher.php
import { Dfuse, FLASH_START, FLASH_SIZE } from './dfuse.js';

const ESPTOOL = 'https://cdn.jsdelivr.net/npm/esptool-js@0.8.1/bundle.js';

// Same addresses and settings as flash.bat in the firmware packages. project = see firmware.php, dir and app = names inside
// the package, id = chip number inside the firmware files, boot = does it need the BOOT button (asked if missing),
// v2 = which builds of TEF v2 run on it (see firmware.php), extra = more files to write.
const ESP = {
    esp32: { project: 'tef', dir: 'esp32/', app: 'firmware.bin', chip: 'ESP32', id: 0, bootloader: 0x1000, v2: ['', 'ARS'] },
    dp666: { project: 'tef', dir: 'dp666/', app: 'firmware.bin', chip: 'ESP32', id: 0, bootloader: 0x1000, boot: 'yes', v2: ['DP666'] },
    dab: { project: 'dab', dir: '', app: 'SI4684-DAB-Receiver.ino.bin', chip: 'ESP32', id: 0, bootloader: 0x1000, boot: 'no', flash: { flashMode: 'dio', flashFreq: '80m', flashSize: '4MB' } },
    attaky: { project: 'tef', dir: 'attaky/', app: 'firmware.bin', chip: 'ESP32-S3', id: 9, bootloader: 0x0, boot: 'no', extra: [[0x410000, 'coredump_blank.bin']], flash: { flashMode: 'dio', flashFreq: '80m', flashSize: '16MB' } },
};

// TEF v2.00 to v2.20 are packaged differently. Their flash.bat formats the storage first, but the last file overwrites all of it anyway.
const V2 = { dir: '', app: 'TEF6686_ESP32.ino.bin', extra: [[0x310000, 'TEF6686_ESP32.spiffs.bin']], flash: { flashMode: 'dio', flashFreq: '80m', flashSize: '4MB' } };

class UserError extends Error {} // its message is shown as is

const $root = $('#flasher');
let device, task = 'flash', busy = false, // task = flash, backup or restore
    slow = false, touched = false;

const isStm = () => device === 'stm32';
const build = () => $root.data('builds')[isStm() ? 'STM32' : ESP[device]?.chip]; // our own FM-DX Tuner build, if there is one
const source = () => task === 'restore' ? 'restore' : $('[name=fl-source]:checked').val();
const wholeFlash = () => ['fmdx', 'restore'].includes(source()) || (source() === 'own' && !!$('#fl-merged')[0].files.length); // one file with everything in it
const bootButton = () => ESP[device]?.boot ?? $('[name=fl-boot]:checked').val();

function log(text) {
    $('#fl-log').prop('hidden', false).find('pre').append(document.createTextNode(text + '\n'));
}

function progress(text, part) {
    $('#fl-percent').text(part === undefined ? '' : Math.floor(part * 100) + '%');
    if ($('#fl-status').text() !== text) $('#fl-status').text(text);
    if (part === undefined) $('#fl-progress').removeAttr('value');
    else $('#fl-progress').val(part);
}

function refresh() {
    const shown = {
        esp: !isStm(), stm32: isStm(),
        boot: !isStm() && bootButton() === 'yes', noboot: !isStm() && bootButton() === 'no',
        fmdx: ESP[device]?.project === 'tef' && !!build(), erase: !isStm() && !wholeFlash(),
        [task]: true,
    };
    $root.find('[data-for]').each(function () { this.hidden = !shown[this.dataset.for]; });
    $('#fl-boot').prop('hidden', isStm() || !!ESP[device]?.boot);
    $('#fl-start').prop('disabled', !isStm() && !bootButton());
}

const STEPS = { device: 0, task: 1, firmware: 1, restore: 1, connect: 2, progress: 3, error: 3, done: 4 };

function go(step) {
    const now = STEPS[step];
    $root.find('.fl-steps li').each(function (i) {
        $(this).toggleClass('done', i < now).attr('aria-current', i === now ? 'step' : null)
            .find('b').html(i < now ? '<i class="fa-solid fa-check"></i>' : i + 1);
    });
    $root.find('.fl-picked').prop('hidden', step === 'device').find('button').prop('hidden', now > 2);
    $root.find('[data-step]').each(function () { this.hidden = this.dataset.step !== step; });
    $root.find('.fl-next').closest('section').find('> .fl-problem').add('#fl-connect-error, #fl-switch-result').text('');
    refresh();
    $root.find(`[data-step=${step}] h3`)[0].focus({ preventScroll: true });
    if ($root[0].getBoundingClientRect().top < 0) $root[0].scrollIntoView();
}

/* ---- Firmware files ---- */

const releases = {}; // per project

async function loadReleases() {
    const { project } = ESP[device];
    $('#fl-release-error').text('');
    $('#fl-release').html('<option value="">Loading…</option>');
    if (!releases[project]) {
        const response = await fetch('/includes/tools/firmware.php?project=' + project).catch(() => null);
        releases[project] = response?.ok ? await response.json().catch(() => null) : null;
        if (ESP[device]?.project !== project) return; // another device was picked in the meantime
    }
    const list = releases[project]?.filter(r => r.build === null || ESP[device].v2?.includes(r.build));
    $('#fl-release-error').text(list ? '' : "The list of releases can't be loaded right now. Try again later, or use your own files.");
    $('#fl-release').empty().append(list?.map(r => $('<option>').val(r.tag).text(r.name + (r.beta ? ' (beta)' : '') + (r.build === 'ARS' ? ' for kits from amateurradioshop.nl (ARS)' : ''))));
}

async function download(url) {
    const response = await fetch(url).catch(() => null);
    if (!response?.ok) throw new UserError("The firmware can't be downloaded right now. Check your internet connection and try again. Nothing was changed on your device.");
    return new Uint8Array(await response.arrayBuffer());
}

function isV2() {
    if (ESP[device]?.project !== 'tef') return false;
    if (source() === 'official') return releases.tef?.find(r => r.tag === $('#fl-release').val())?.build != null;
    return source() === 'own' && [...$('#fl-folder')[0].files].some(f => f.name === V2.app);
}

const espLayout = () => isV2() ? { ...ESP[device], ...V2 } : ESP[device];

async function espFile(name) {
    if (source() === 'official') {
        return download('/includes/tools/firmware.php?' + new URLSearchParams({ project: ESP[device].project, tag: $('#fl-release').val(), file: name }));
    }
    const file = [...$('#fl-folder')[0].files].find(f => f.webkitRelativePath.endsWith('/' + name));
    if (!file) throw new UserError(`The folder has no ${name}. Pick the unzipped firmware package, the folder with flash.bat in it.`);
    return new Uint8Array(await file.arrayBuffer());
}

// FM-DX Tuner for ESP32 (Arduino's .merged.bin) and backups are one file for the whole flash: bootloader, partitions and program
async function wholeFirmware() {
    const backup = task === 'restore', esp = ESP[device];
    const file = source() !== 'fmdx' && $(backup ? '#fl-restore' : '#fl-merged')[0].files[0];
    if (backup && !file) throw new UserError('Pick your backup first.');
    const data = file ? new Uint8Array(await file.arrayBuffer()) : await download(build());
    const valid = data.length > 0x10000
        && data[esp.bootloader] === 0xE9 && (data[esp.bootloader + 12] | data[esp.bootloader + 13] << 8) === esp.id
        && data[0x8000] === 0xAA && data[0x8001] === 0x50 && data[0x10000] === 0xE9;
    if (!valid) throw new UserError("This file isn't a complete firmware for this radio." + (backup ? '' : ' Pick the one that ends with .merged.bin.'));
    return [{ address: 0, name: file ? file.name : 'FM-DX Tuner', data }];
}

async function espFirmware() {
    if (wholeFlash()) return wholeFirmware();
    if (source() === 'own' && !$('#fl-folder')[0].files.length) throw new UserError('Pick a folder or a file first.');
    const esp = espLayout();
    const files = [
        [esp.bootloader, esp.dir + 'bootloader.bin'],
        [0x8000, esp.dir + 'partitions.bin'],
        [0xE000, 'boot_app0.bin'],
        [0x10000, esp.dir + esp.app],
        ...esp.extra ?? [],
    ];
    const loaded = await Promise.all(files.map(async ([address, name]) => ({ address, name, data: await espFile(name) })));

    for (const { name, data } of loaded) {
        const image = name.endsWith('bootloader.bin') || name.endsWith(esp.app), partitions = name.endsWith('partitions.bin');
        if ((image && (data[0] !== 0xE9 || (data[12] | data[13] << 8) !== esp.id)) || (partitions && (data[0] !== 0xAA || data[1] !== 0x50))) {
            throw new UserError(`${name} is damaged or made for another radio.`);
        }
    }
    return loaded;
}

async function stmFirmware() {
    const input = { own: '#fl-bin', restore: '#fl-restore' }[source()], file = input && $(input)[0].files[0];
    if (input && !file) throw new UserError('Pick a .bin file first.');
    const data = input ? new Uint8Array(await file.arrayBuffer()) : await download(build());

    // Every STM32 program starts with its stack address (in RAM) and start address (in flash)
    const view = new DataView(data.buffer);
    const valid = data.length > 256 && data.length <= FLASH_SIZE && view.getUint32(0, true) >>> 16 === 0x2000
        && view.getUint32(4, true) >= FLASH_START && view.getUint32(4, true) < FLASH_START + data.length;
    if (!valid) throw new UserError("This file isn't firmware for the Headless TEF.");
    return data;
}

function offerBackup(data) {
    return $('#fl-backup').prop('hidden', false).find('a')
        .attr({ href: URL.createObjectURL(new Blob([data])), download: (isStm() ? 'headless-tef' : device) + '-backup.bin' })[0];
}

/* ---- ESP32 ---- */

async function backupEsp(loader, size) {
    try {
        if (!size) throw new Error('Unknown flash size');
        const data = new Uint8Array(size), PART = 0x40000; // the chip sends a checksum with every part
        for (let pos = 0; pos < size; pos += PART) {
            data.set(await loader.readFlash(pos, PART, (_, read) => progress('Saving the backup…', (pos + read) / size)), pos);
        }
        offerBackup(data).click();
    } catch (error) {
        log(String(error));
        throw new UserError('The backup failed. Nothing was changed on your device. Check the USB cable, or try another one, and try again.');
    }
}

async function writeEsp(loader, files) {
    touched = true;
    if (!wholeFlash() && $('#fl-erase').prop('checked')) {
        progress('Erasing, this can take a minute…');
        await loader.eraseFlash();
    }

    const total = files.reduce((sum, f) => sum + f.data.length, 0);
    await loader.writeFlash({
        fileArray: files,
        flashMode: 'keep', flashFreq: 'keep', flashSize: 'keep', ...(!wholeFlash() && espLayout().flash),
        eraseAll: false,
        compress: true,
        reportProgress(index, written) {
            const before = files.slice(0, index).reduce((sum, f) => sum + f.data.length, 0);
            const part = Math.min((before + written) / total, 1);
            progress('Writing the firmware…', part);
        },
    });
}

async function runEsp(port) {
    progress('Loading…');
    const files = task === 'backup' ? [] : await espFirmware();
    const { ESPLoader, Transport } = await import(ESPTOOL).catch(() => {
        throw new UserError("The flashing tool can't be loaded. Check your internet connection, or turn off your ad blocker for this page.");
    });

    progress('Connecting to the radio…');
    const transport = new Transport(port);
    const loader = new ESPLoader({
        transport,
        baudrate: slow ? 115200 : 921600, // a retry goes slower, for bad cables
        terminal: { clean() {}, writeLine: log, write: log },
    });
    try {
        await loader.main();
        const esp = ESP[device];
        if (loader.chip.CHIP_NAME !== esp.chip) {
            throw new UserError(`This radio has an ${loader.chip.CHIP_NAME} chip, but the one you picked has an ${esp.chip}. Go back and pick the right device. Nothing was changed.`);
        }

        const size = loader.flashSizeBytes(await loader.detectFlashSize() ?? '');
        if (size > 0 && files.some(f => f.address + f.data.length > size)) {
            throw new UserError("This firmware is too big for your radio's memory. Nothing was changed.");
        }
        await (task === 'backup' ? backupEsp(loader, Math.max(size, 0)) : writeEsp(loader, files));

        // From here on everything is written and checked, so a failed restart is not an error
        progress('Restarting the radio…');
        try {
            if (bootButton() === 'yes') {
                // Most radios with a BOOT button have no reset line on USB. Same as flash.bat: the watchdog restarts them.
                await loader.writeReg(0x3FF480A4, 0x50D83AA1);
                await loader.writeReg(0x3FF48090, 300000);
                await loader.writeReg(0x3FF4808C, 0xC0007F00);
            }
            await loader.after('hard_reset');
        } catch (error) {
            log('Restart failed: ' + error);
        }
    } catch (error) {
        // Firefox takes an empty answer from older CH340 Windows drivers (3.9, fixed in 4.0, bugzilla 2053974) for the end of the connection and drops all data.
        // The library gives up reading then, although the port is still there.
        if (!touched && !(error instanceof UserError) && !transport.readLoopActive && port.readable) {
            log(String(error));
            throw new UserError("Your browser can't read from this radio's USB driver. This happens in Firefox with older CH340 drivers on Windows, your radio is fine. Open this page in Chrome or Edge, or update the CH340 driver to version 4 or newer, and try again. Nothing was changed.");
        }
        throw error;
    } finally {
        await transport.disconnect().catch(error => log('Disconnect: ' + error));
    }
}

/* ---- STM32 ---- */

async function runStm(usb) {
    progress('Loading…');
    const firmware = task === 'backup' ? null : await stmFirmware();
    const dfu = new Dfuse(usb);
    try {
        progress('Connecting to the tuner…');
        await dfu.open().catch(error => {
            log(String(error));
            throw new UserError(error.name === 'SecurityError' || error.name === 'NetworkError'
                ? "The tuner can't be opened. On Windows it needs a USB driver first, see \"It's not in the list, or Windows won't open it\" in the previous step."
                : 'The tuner does not respond. Unplug it, put it in flashing mode again and retry.');
        });

        // Many people run their own build, so keep a copy. After a failed attempt the chip only holds leftovers.
        if (!touched || !firmware) {
            const link = offerBackup(await dfu.read(FLASH_SIZE, part => progress('Saving the backup…', part)));
            if (!firmware) link.click();
        }

        if (firmware) {
            touched = true;
            await dfu.write(firmware, part => progress('Writing the firmware…', part));
            const written = await dfu.read(firmware.length, part => progress('Checking the firmware…', part));
            if (written.some((byte, i) => byte !== firmware[i])) throw new UserError('The firmware was not written correctly. Please try again.');
        }

        await dfu.leave().catch(error => log('Restart failed: ' + error));
    } finally {
        await usb.close().catch(error => log('Disconnect: ' + error));
    }
}

// fm-dx-tuner jumps to the bootloader when DTR and RTS swap 5 times (see kkonradpl/tef-bootloader).
// Both have to change at once. Windows sends an RTS change only together with the next DTR change, so RTS goes first.
// Other systems send them one by one, which the tuner ignores, so the button is Windows only.
async function switchToBootloader() {
    const port = await navigator.serial.requestPort();
    let gone = false;
    port.addEventListener('disconnect', () => { gone = true; });
    await port.open({ baudRate: 115200 });
    try {
        for (let i = 0; i < 12 && !gone; i++) {
            await port.setSignals({ requestToSend: i % 2 === 1 });
            await port.setSignals({ dataTerminalReady: i % 2 === 0 });
            await new Promise(done => setTimeout(done, 10));
        }
        await new Promise(done => setTimeout(done, 1000));
    } catch (error) {
        gone = true; // the port disappears once the tuner has switched
    }
    await port.close().catch(() => {});
    return gone;
}

/* ---- Wizard ---- */

function explain(error) {
    if (error instanceof UserError) return error.message;
    const text = String(error?.message ?? error);
    if (/failed to open (serial )?port|already open/i.test(text)) return 'The port is used by another program. Close everything that talks to the radio (XDR-GTK, FM-DX Webserver, Arduino…) and try again.';
    if (/device has been lost|disconnected/i.test(text)) return 'The connection was lost. Check the USB cable, or try another one, and try again.';
    if (touched) return 'Flashing failed halfway. Check the USB cable, or try another one, and try again.';
    if (isStm()) return 'The tuner stopped responding. Unplug it, put it in flashing mode again and retry.';
    if (device === 'dab') return 'The receiver does not respond. Make sure it is switched on. If it still fails, hold the BOOT button on the ESP32 board inside while you press "Connect".';
    if (device === 'attaky') return 'The radio does not respond. Make sure it is switched on, and try another USB cable.';
    return bootButton() === 'yes'
        ? 'The radio does not respond. Switch it off, hold the BOOT button while you switch it on, and try again.'
        : 'The radio does not respond. Make sure it is switched on. If it still fails, your radio probably has a BOOT button: look for it, and choose "Yes" in the previous step.';
}

// Firefox has serial (ESP32) but no USB (Headless TEF)
$('#fl-browser').prop('hidden', !!navigator.serial);
$('#fl-firefox').prop('hidden', !navigator.serial || !!navigator.usb);

$root.on('click', '[data-device]', function () {
    device = this.dataset.device;
    const supported = isStm() ? navigator.usb : navigator.serial;
    // Right below the clicked card, so it can't be missed
    $('#fl-unsupported').insertAfter(this.parentNode).prop('hidden', !!supported);
    if (!supported) return $('#fl-unsupported')[0].scrollIntoView({ block: 'nearest' });

    $root.find('.fl-picked img').attr('src', $(this).find('img').attr('src'));
    $root.find('.fl-picked strong').text($(this).find('strong').text());
    task = 'flash';
    slow = touched = false;
    $('#fl-backup, #fl-log').prop('hidden', true).find('pre').empty();
    $('#fl-erase').prop('checked', false);
    const official = !isStm() || !!build();
    $('#fl-official').prop('hidden', !official);
    $(`[name=fl-source][value=${official ? 'official' : 'own'}]`).prop('checked', true);
    $('#fl-switch').prop('hidden', !navigator.serial || !/Windows/.test(navigator.userAgent));
    if (!isStm()) loadReleases();
    go('task');
});

$root.on('click', '[data-task]', function () {
    task = this.dataset.task;
    const step = { flash: 'firmware', backup: 'connect', restore: 'restore' }[task];
    $('#fl-connect-back').attr('data-go', task === 'backup' ? 'task' : step);
    go(step);
});

$root.on('click', '[data-go]', function () { go(this.dataset.go); });
$root.on('change', '[type=radio]', refresh);
$root.on('change', '[type=file]', function () {
    const file = this.files[0], name = file?.webkitRelativePath.split('/')[0] || file?.name;
    $(this).siblings('output').text(name || (this.webkitdirectory ? 'No folder chosen' : 'No file chosen'));
    // A package folder or a single file, the last one picked counts
    const other = { 'fl-folder': '#fl-merged', 'fl-merged': '#fl-folder' }[this.id];
    if (file && other && $(other)[0].files.length) $(other).val('').trigger('change');
    refresh();
});

// v2 and v3 store their settings differently, so start clean
$('#fl-release, #fl-folder, [name=fl-source]').on('change', () => $('#fl-erase').prop('checked', isV2()));

$root.on('click', '.fl-next', async function () {
    const $error = $(this).closest('section').find('> .fl-problem').text('');
    try {
        // Own files are checked right away, so a wrong one shows up here
        if (source() !== 'official') await (isStm() ? stmFirmware() : espFirmware());
        else if (!isStm() && !$('#fl-release').val()) throw new UserError('Pick a release first.');
        go('connect');
    } catch (error) {
        $error.text(error instanceof UserError ? error.message : "The files can't be read. Please pick them again.");
    }
});

$('#fl-switch-button').on('click', async function () {
    const $result = $('#fl-switch-result').text('');
    try {
        $result.text(await switchToBootloader() ? 'Done! Continue below.' : "The tuner didn't switch. Please use the BOOT pin instead.");
    } catch (error) {
        if (error.name !== 'NotFoundError') $result.text(explain(error)); // NotFoundError = the list was closed
    }
});

$('#fl-start').on('click', async function () {
    if (busy) return;
    $('#fl-connect-error').text('');
    let target;
    try {
        target = isStm()
            ? await navigator.usb.requestDevice({ filters: [{ vendorId: 0x0483, productId: 0xdf11 }] })
            : await navigator.serial.requestPort();
    } catch (error) {
        $('#fl-connect-error').text(error.name === 'NotFoundError' ? 'No device was picked.' : "The browser didn't allow access to the device.");
        return;
    }

    busy = true;
    go('progress');
    try {
        await (isStm() ? runStm(target) : runEsp(target));
        slow = touched = false;
        go('done');
    } catch (error) {
        log(String(error?.stack ?? error));
        $('#fl-error').text(explain(error));
        $('#fl-incomplete').prop('hidden', !touched);
        slow = true;
        go('error');
    } finally {
        busy = false;
    }
});

window.addEventListener('beforeunload', event => { if (busy) event.preventDefault(); });
