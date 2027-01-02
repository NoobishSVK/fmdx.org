<?php
// Our own builds of FM-DX Tuner, which has no releases, per chip. If a file is missing, FM-DX Tuner is not offered for that chip.
$builds = [
    // AmateurAudioDude/FM-DX-Tuner, branch aad3-project, commit bacbcab + data/firmware/headless-tef.patch (internal clock, works without the 8 MHz crystal).
    // Copy presets/tef-headless/* to the main folder, board GENERIC_F072CBTX (USB: None). Needs STM32duino 2.x and TinyUSB 0.18.0: newer TinyUSB has no sound.
    // Build with -DPIN_WIRE_SDA=PB9 -DPIN_WIRE_SCL=PB8: the board's default I2C pins are wrong for the Headless TEF, it freezes with all LEDs on.
    'STM32' => '/data/firmware/headless-tef.bin',
    // Commit 1d42b75 + data/firmware/fm-dx-tuner-esp32.patch (detects all four crystals), default config, board ESP32 Dev Module
    // (package 3.3.13, Flash Mode: DIO), the .merged.bin
    'ESP32' => '/data/firmware/fm-dx-tuner-esp32.bin',
    'ESP32-S3' => '/data/firmware/fm-dx-tuner-esp32s3.bin',   // Attaky, the .merged.bin
];
$root = $_SERVER['DOCUMENT_ROOT'];
$builds = array_filter($builds, fn($file) => is_file($root . $file));
$builds = array_map(fn($file) => $file . '?v=' . filemtime($root . $file), $builds); // so browsers don't keep an old build

// Device cards, grouped by type: [device in flasher.js, name, description, transparent picture]
$devices = [
    'FM receivers' => [
        ['esp32', 'TEF with a screen', 'Every other model', '/img/projects/web-flasher/tef.webp'],
        ['dp666', 'DP-666', 'DEEPELEC and Sparkelec', '/img/projects/web-flasher/dp666.webp'],
        ['attaky', 'Attaky', 'All Attaky receivers (ESP32-S3)', 'https://attaky.com/images/logo-horizontal-v1.png'],
    ],
    'Headless TEF receivers' => [
        ['stm32', 'Headless TEF', 'The full size board', '/img/projects/web-flasher/headless-tef.webp'],
        ['stm32', 'Headless TEF Lite', 'One antenna input', 'https://raw.githubusercontent.com/FMDX-org/headless-tef-lite/main/Headless_TEF_lite.png'],
        ['stm32', 'Headless TEF Lite SE', 'Separate FM and AM inputs', 'https://raw.githubusercontent.com/FMDX-org/Headless-TEF-lite-SE/main/picture.png'],
    ],
    'DAB receivers' => [
        ['dab', 'ESP32 DAB+ Tuner', 'SI4684 with an ESP32', '/img/projects/web-flasher/dab.webp'],
    ],
];

$pageTitle = 'Web Flasher';
include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
                    <div class="panel panel-big text-center panel-page">
                        <h2>Web Flasher</h2>
                        <style>
                            /* Scoped to this page only */
                            #flasher { text-align: left; scroll-margin-top: 20px; }
                            #flasher [hidden] { display: none !important; }
                            #flasher h3 { margin: 1.2em 0 0.6em; line-height: 1.25; outline: none; text-wrap: balance; }
                            #flasher h4 { font-size: 19px; margin: 1.5em 0 0.4em; }
                            #flasher p { line-height: 1.5; }
                            #flasher :focus-visible, #flasher label:has(:focus-visible) { outline: 2px solid var(--color-main); outline-offset: 3px; }
                            #flasher h3:focus-visible, #flasher label :focus-visible:not(select) { outline: none; }

                            /* Step bar */
                            #flasher .fl-steps { display: flex; gap: 8px; margin: 20px 0 0; padding: 0; list-style: none; }
                            #flasher .fl-steps li { flex: 1; display: flex; align-items: center; justify-content: center; gap: 10px; padding: 10px; border-radius: 15px; background: var(--color-1); color: #a9b5b0; }
                            #flasher .fl-steps b { display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%; background: var(--color-main-dark); font-size: 14px; }
                            #flasher .fl-steps .done { color: var(--color-main); }
                            #flasher .fl-steps [aria-current] { background: var(--color-2); color: white; font-weight: 700; }
                            #flasher .fl-steps [aria-current] b, #flasher .fl-steps .done b { background: var(--color-main); color: var(--color-1); }

                            /* Device cards, text over the picture */
                            #flasher .fl-devices { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
                            #flasher .fl-devices button { position: relative; height: 230px; padding: 0; border: 0; border-radius: 15px; overflow: hidden; background: #2e494066; color: white; font: inherit; text-align: left; cursor: pointer; transition: 0.3s ease background-color; }
                            #flasher .fl-devices button:hover { background: #2e4940b3; }
                            #flasher .fl-devices img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; padding: 15px 20px 87px; }
                            #flasher .fl-devices span { position: absolute; inset: auto 0 0; padding: 10px 18px 12px; background: #25272e99; }
                            #flasher .fl-devices strong { display: block; font-size: 20px; line-height: 1.3; color: var(--color-main); }

                            /* The picked device, above every later step */
                            #flasher .fl-picked { display: flex; align-items: center; gap: 15px; margin-top: 15px; padding: 10px 20px; border-radius: 15px; background: #2e494066; }
                            #flasher .fl-picked img { width: 80px; height: 50px; object-fit: contain; }
                            #flasher .fl-picked strong { flex: 1; font-size: 20px; }

                            /* Options: the whole tile is the radio button or switch, extra settings open inside it */
                            #flasher fieldset { display: grid; gap: 10px; min-width: 0; border: 0; margin: 0 0 25px; padding: 0; }
                            #flasher legend { margin-bottom: 10px; padding: 0; font-size: 19px; }
                            #flasher .fl-pair { grid-template-columns: 1fr 1fr; }
                            #flasher .fl-pair > p { grid-column: 1 / -1; margin: 0; color: #c3cdc9; }
                            #flasher .fl-option { border: 2px solid transparent; border-radius: 15px; background: var(--color-1); transition: 0.3s ease border-color, 0.3s ease background-color; }
                            #flasher .fl-option:hover { background: var(--color-main-dark); }
                            #flasher .fl-option:has(> label > input:checked) { border-color: var(--color-main); background: var(--color-main-dark); }
                            #flasher .fl-option > label { display: flex; align-items: center; gap: 18px; padding: 15px 20px; border-radius: 15px; cursor: pointer; }
                            #flasher .fl-option > label > i { width: 28px; font-size: 24px; text-align: center; color: var(--color-main); }
                            #flasher .fl-option > label > span { flex: 1; color: #c3cdc9; line-height: 1.4; }
                            #flasher .fl-option > label strong { display: block; font-size: 18px; color: white; }
                            #flasher .fl-option > label > input { appearance: none; flex: none; width: 22px; height: 22px; margin: 0; border: 2px solid #7f918a; border-radius: 50%; cursor: pointer; transition: 0.2s ease all; }
                            #flasher .fl-option > label > input:checked { border: 7px solid var(--color-main); background: white; }
                            #flasher .fl-option > label > input[type=checkbox] { width: 46px; height: 26px; border-radius: 13px; background: radial-gradient(circle at 11px 50%, #c3cdc9 7px, transparent 8px); }
                            #flasher .fl-option > label > input[type=checkbox]:checked { border: 2px solid var(--color-main); background: radial-gradient(circle at 31px 50%, var(--color-1) 7px, transparent 8px) var(--color-main); }
                            #flasher button.fl-option { display: flex; align-items: center; gap: 18px; width: 100%; padding: 18px 20px; color: #c3cdc9; font: inherit; line-height: 1.4; text-align: left; cursor: pointer; }
                            #flasher button.fl-option i { width: 28px; font-size: 24px; text-align: center; color: var(--color-main); }
                            #flasher button.fl-option span { flex: 1; }
                            #flasher button.fl-option strong { display: block; font-size: 18px; color: white; }
                            #flasher .fl-tasks { display: grid; gap: 10px; }
                            #flasher .fl-more { padding: 0 20px 18px 66px; }
                            #flasher .fl-more p { margin: 0 0 12px; }
                            #flasher .fl-more .fl-or { margin-top: 22px; }
                            #flasher .fl-more > p:last-child { margin: 0; }
                            #flasher .fl-option:not(:has(> label > input:checked)) .fl-more { display: none; }
                            #flasher select { width: 100%; min-height: 48px; padding: 0 12px; border: 1px solid var(--color-main); border-radius: 5px; background: var(--color-1); color: white; font: inherit; }

                            /* File picker: our own button instead of the browser's */
                            #flasher .fl-file { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; width: fit-content; max-width: 100%; border-radius: 5px; cursor: pointer; }
                            #flasher .fl-file input { position: absolute; opacity: 0; width: 1px; height: 1px; }
                            #flasher .fl-file output { overflow-wrap: anywhere; color: #c3cdc9; }

                            #flasher .fl-problem { color: #ff8080; }
                            #flasher .fl-problem:empty { display: none; }
                            #flasher .fl-buttons { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin: 25px 0; }
                            #flasher .fl-more .btn-second { background: var(--color-1); }
                            #flasher button:disabled { filter: grayscale(1) opacity(0.6); cursor: not-allowed; }

                            /* Progress and result */
                            #flasher .fl-center { text-align: center; }
                            #flasher .fl-center .fl-buttons { justify-content: center; }
                            #flasher .fl-center > i { margin-top: 35px; font-size: 72px; color: var(--color-main); }
                            #flasher .fl-center > .fa-circle-xmark { color: var(--color-red); }
                            #flasher .fl-status { display: flex; justify-content: space-between; align-items: baseline; gap: 20px; min-height: 40px; margin: 0 0 8px; font-size: 19px; }
                            #flasher #fl-percent { font-size: 30px; font-weight: 700; color: var(--color-main); font-variant-numeric: tabular-nums; }
                            #flasher progress { appearance: none; display: block; width: 100%; height: 18px; border: 0; border-radius: 9px; overflow: hidden; background: var(--color-1); }
                            #flasher progress::-webkit-progress-bar { background: transparent; }
                            #flasher progress::-webkit-progress-value { border-radius: 9px; background: var(--color-main); }
                            #flasher progress::-moz-progress-bar { border-radius: 9px; background: var(--color-main); }
                            #flasher progress:indeterminate { background: linear-gradient(var(--color-main), var(--color-main)) 0 0 / 40% 100% no-repeat var(--color-1); animation: fl-wait 1.6s ease-in-out infinite alternate; }
                            #flasher progress:indeterminate::-moz-progress-bar { background: transparent; }
                            @keyframes fl-wait { to { background-position: 100% 0; } }
                            #flasher pre { max-height: 250px; margin: 0; overflow: auto; font-size: 12px; white-space: pre-wrap; }

                            @media only screen and (max-width: 920px) {
                                #flasher .fl-devices, #flasher .fl-pair { grid-template-columns: 1fr; }
                                #flasher .fl-devices button { height: 200px; }
                                #flasher .fl-steps li { flex-direction: column; gap: 4px; padding: 8px 2px; font-size: 13px; }
                                #flasher .fl-picked { gap: 10px; padding: 10px 14px; }
                                #flasher .fl-picked img { width: 56px; }
                                #flasher .fl-picked strong { min-width: 0; font-size: 17px; line-height: 1.3; }
                                #flasher .fl-picked button { flex: none; width: auto; margin: 0; padding: 0 14px; }
                                #flasher .fl-option > label { gap: 14px; padding: 14px; }
                                #flasher .fl-more { padding: 0 14px 16px; }
                                #flasher .fl-buttons .btn-small { flex: 1 1 auto; }
                            }
                            @media (prefers-reduced-motion: reduce) { #flasher progress { animation: none !important; } }
                        </style>

                        <p class="text-left">Update the firmware of your receiver right here in your browser. Everything happens between your browser and the device.</p>
                        <noscript><p class="color-red">The flasher needs JavaScript.</p></noscript>

                        <div id="flasher" data-builds="<?= htmlspecialchars(json_encode($builds)) ?>">
                            <ol class="fl-steps" aria-label="Progress">
                                <li aria-current="step"><b>1</b>Device</li>
                                <li><b>2</b>Task</li>
                                <li><b>3</b>Connect</li>
                                <li><b>4</b>Finish</li>
                            </ol>

                            <div class="fl-picked" hidden>
                                <img src="data:," alt=""><strong></strong>
                                <button type="button" class="btn-small btn-second" data-go="device">Change</button>
                            </div>

                            <section data-step="device">
                                <div class="box note note-error" id="fl-browser" hidden><i class="fa-solid fa-triangle-exclamation"></i><p>Please open this page in <strong>Chrome or Edge on a computer</strong>. The flasher doesn't work in Safari, old Firefox versions or on phones.</p></div>
                                <div class="box note" id="fl-firefox" hidden><i class="fa-solid fa-circle-info"></i><p>In Firefox you can flash <strong>ESP32 radios</strong>, but a <strong>Headless TEF</strong> needs Chrome or Edge. If your radio doesn't respond on Windows, update its CH340 USB driver or use Chrome or Edge.</p></div>
                                <h3 tabindex="-1">Choose your device</h3>
                                <?php foreach ($devices as $type => $cards): ?>
                                <h4><?= $type ?></h4>
                                <div class="fl-devices">
                                    <?php foreach ($cards as [$device, $name, $text, $image]): ?>
                                    <button type="button" data-device="<?= $device ?>"><img src="<?= $image ?>" alt=""><span><strong><?= $name ?></strong><?= $text ?></span></button>
                                    <?php endforeach; ?>
                                </div>
                                <?php endforeach; ?>
                                <div class="box note note-error" id="fl-unsupported" role="alert" hidden><i class="fa-solid fa-triangle-exclamation"></i><p>Your browser can't talk to this device. Please open this page in <strong>Chrome or Edge on a computer</strong>.</p></div>
                            </section>

                            <section data-step="task" hidden>
                                <h3 tabindex="-1">What do you want to do?</h3>
                                <div class="fl-tasks">
                                    <button type="button" class="fl-option" data-task="flash"><i class="fa-solid fa-bolt"></i><span><strong>Flash firmware</strong>Update the device or install another version</span><i class="fa-solid fa-chevron-right"></i></button>
                                    <button type="button" class="fl-option" data-task="backup"><i class="fa-solid fa-floppy-disk"></i><span><strong>Back up</strong>Save everything on the device to a .bin file, nothing gets changed</span><i class="fa-solid fa-chevron-right"></i></button>
                                    <button type="button" class="fl-option" data-task="restore"><i class="fa-solid fa-clock-rotate-left"></i><span><strong>Restore a backup</strong>Put a saved .bin file back on the device</span><i class="fa-solid fa-chevron-right"></i></button>
                                </div>
                                <div class="fl-buttons"><button type="button" class="btn-small btn-second" data-go="device"><i class="fa-solid fa-arrow-left"></i>Back</button></div>
                            </section>

                            <section data-step="restore" hidden>
                                <h3 tabindex="-1">Choose your backup</h3>
                                <div class="box">
                                    <p>Everything on the device is replaced by the backup, including settings and memory channels. Only use a backup of the same device.</p>
                                    <label class="fl-file"><input type="file" id="fl-restore" accept=".bin"><span class="btn-small btn-second"><i class="fa-solid fa-file"></i>Choose file</span><output>No file chosen</output></label>
                                </div>
                                <p class="fl-problem" role="alert"></p>
                                <div class="fl-buttons">
                                    <button type="button" class="btn-small btn-second" data-go="task"><i class="fa-solid fa-arrow-left"></i>Back</button>
                                    <button type="button" class="btn-small fl-next">Next<i class="fa-solid fa-arrow-right"></i></button>
                                </div>
                            </section>

                            <section data-step="firmware" hidden>
                                <h3 tabindex="-1">Choose the firmware</h3>
                                <fieldset aria-label="Firmware">
                                    <div class="fl-option" id="fl-official">
                                        <label><i class="fa-solid fa-cloud-arrow-down"></i>
                                            <span data-for="esp"><strong>Official release</strong>The normal firmware, straight from GitHub</span>
                                            <span data-for="stm32"><strong>FM-DX Tuner</strong>Ready-made with the default settings, for all Headless TEF boards</span>
                                            <input type="radio" name="fl-source" value="official"></label>
                                        <div class="fl-more" data-for="esp">
                                            <select id="fl-release" aria-label="Release"></select>
                                            <p class="fl-problem" id="fl-release-error" role="alert"></p>
                                        </div>
                                    </div>
                                    <div class="fl-option" data-for="fmdx">
                                        <label><i class="fa-solid fa-computer"></i>
                                            <span><strong>FM-DX Tuner</strong>Light firmware to control the radio from a computer</span>
                                            <input type="radio" name="fl-source" value="fmdx"></label>
                                        <div class="fl-more">
                                            <p>For use with XDR-GTK or FM-DX Webserver. The radio's own screen and buttons won't work with it. <strong>It replaces everything on the radio, including your settings and memory channels.</strong></p>
                                        </div>
                                    </div>
                                    <div class="fl-option">
                                        <label><i class="fa-solid fa-folder-open"></i>
                                            <span data-for="esp"><strong>My own files</strong>Any other firmware from your computer, like a beta or your own build</span>
                                            <span data-for="stm32"><strong>My own file</strong>FM-DX Tuner compiled with your own settings</span>
                                            <input type="radio" name="fl-source" value="own"></label>
                                        <div class="fl-more" data-for="esp">
                                            <p><strong>Firmware package</strong> (for TEF radios 2.00 or newer): unzip it and pick the folder with <code>flash.bat</code> in it. Your browser may call this an upload, but the files stay on your computer.</p>
                                            <label class="fl-file"><input type="file" id="fl-folder" webkitdirectory><span class="btn-small btn-second"><i class="fa-solid fa-folder"></i>Choose folder</span><output>No folder chosen</output></label>
                                            <p class="fl-or"><strong>Single file</strong>, like your own build of <a href="https://github.com/kkonradpl/fm-dx-tuner" target="_blank" class="color-main">FM-DX Tuner</a>: pick the one that ends with <code>.merged.bin</code>. It replaces everything on the radio, including settings and memory channels.</p>
                                            <label class="fl-file"><input type="file" id="fl-merged" accept=".bin"><span class="btn-small btn-second"><i class="fa-solid fa-file"></i>Choose file</span><output>No file chosen</output></label>
                                        </div>
                                        <div class="fl-more" data-for="stm32">
                                            <p>Pick the <code>.bin</code> file you compiled from <a href="https://github.com/kkonradpl/fm-dx-tuner" target="_blank" class="color-main">fm-dx-tuner</a>.</p>
                                            <label class="fl-file"><input type="file" id="fl-bin" accept=".bin"><span class="btn-small btn-second"><i class="fa-solid fa-file"></i>Choose file</span><output>No file chosen</output></label>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset data-for="erase" aria-label="Before flashing">
                                    <div class="fl-option">
                                        <label><i class="fa-solid fa-eraser"></i>
                                            <span><strong>Erase everything first</strong>For versions older than 3.00, or if the radio misbehaves after an update</span>
                                            <input type="checkbox" role="switch" id="fl-erase"></label>
                                        <div class="fl-more"><p class="fl-problem">This deletes everything you saved on the radio: settings, memory channels, logbook.</p></div>
                                    </div>
                                </fieldset>
                                <p class="fl-problem" role="alert"></p>
                                <div class="fl-buttons">
                                    <button type="button" class="btn-small btn-second" data-go="task"><i class="fa-solid fa-arrow-left"></i>Back</button>
                                    <button type="button" class="btn-small fl-next">Next<i class="fa-solid fa-arrow-right"></i></button>
                                </div>
                            </section>

                            <section data-step="connect" hidden>
                                <h3 tabindex="-1">Connect the device</h3>
                                <fieldset id="fl-boot" class="fl-pair">
                                    <legend>Does your radio have a BOOT button?</legend>
                                    <div class="fl-option"><label><span><strong>Yes</strong></span><input type="radio" name="fl-boot" value="yes"></label></div>
                                    <div class="fl-option"><label><span><strong>No, or I'm not sure</strong></span><input type="radio" name="fl-boot" value="no"></label></div>
                                    <p>It can be hidden in a small hole on the side, or behind the headphone jack.</p>
                                </fieldset>

                                <ol class="steps" data-for="boot">
                                    <li><span>Switch the radio <strong>off</strong> and connect it with a USB cable.</span></li>
                                    <li><span>Hold the <strong>BOOT button</strong> and switch the radio <strong>on</strong>. Then let go of the button. The screen stays dark, that's correct.</span></li>
                                    <li><span>Press <strong>Connect</strong> and pick the radio in the list. It's often called <em>CH340</em>, <em>CP210x</em> or <em>USB Serial</em>.</span></li>
                                </ol>
                                <ol class="steps" data-for="noboot">
                                    <li><span>Connect the radio with a USB cable and switch it <strong>on</strong>.</span></li>
                                    <li><span>Press <strong>Connect</strong> and pick the radio in the list. It's often called <em>CH340</em>, <em>CP210x</em> or <em>USB Serial</em>.</span></li>
                                </ol>
                                <details class="box" data-for="esp"><summary>The radio is not in the list</summary>
                                    <p>Try another USB cable first, many of them only charge. If that doesn't help, install the driver for
                                    <a href="https://www.wch-ic.com/downloads/CH341SER_EXE.html" target="_blank" class="color-main">CH340</a> or
                                    <a href="https://www.silabs.com/developer-tools/usb-to-uart-bridge-vcp-drivers" target="_blank" class="color-main">CP210x</a>.</p>
                                </details>

                                <div data-for="stm32">
                                    <div id="fl-switch" class="box">
                                        <p><strong>Does the tuner already work?</strong> Then try this first, so you don't have to touch the BOOT pin. Close XDR-GTK or FM-DX Webserver before you do.</p>
                                        <button type="button" class="btn-small btn-second" id="fl-switch-button"><i class="fa-solid fa-repeat"></i>Switch to flashing mode</button>
                                        <p id="fl-switch-result" role="status"></p>
                                    </div>
                                    <ol class="steps">
                                        <li><span>Unplug the tuner and short the <strong>BOOT</strong> pin to <strong>3.3V</strong>.</span></li>
                                        <li><span>Plug it into USB, then remove the short. The tuner is in <strong>flashing mode</strong> now.</span></li>
                                        <li><span>Press <strong>Connect</strong> and pick <em>STM32 BOOTLOADER</em> in the list.</span></li>
                                    </ol>
                                    <details class="box"><summary>It's not in the list, or Windows won't open it</summary>
                                        <p>Windows needs a USB driver for this, only once. Keep the tuner in flashing mode, open <a href="https://zadig.akeo.ie/" target="_blank" class="color-main">Zadig</a>, turn on <em>Options &gt; List All Devices</em>, pick <strong>STM32 BOOTLOADER</strong> (nothing else!), choose <strong>WinUSB</strong> and press the install button.</p>
                                    </details>
                                </div>

                                <p class="fl-problem" id="fl-connect-error" role="alert"></p>
                                <div class="fl-buttons">
                                    <button type="button" class="btn-small btn-second" id="fl-connect-back"><i class="fa-solid fa-arrow-left"></i>Back</button>
                                    <button type="button" class="btn-small" id="fl-start"><i class="fa-solid fa-plug"></i>Connect</button>
                                </div>
                            </section>

                            <section data-step="progress" hidden>
                                <h3 tabindex="-1"><span data-for="flash">Flashing</span><span data-for="backup">Backing up</span><span data-for="restore">Restoring</span></h3>
                                <p class="fl-status"><span id="fl-status" role="status"></span><span id="fl-percent" aria-hidden="true"></span></p>
                                <progress id="fl-progress" max="1" aria-labelledby="fl-status"></progress>
                                <div class="box note"><i class="fa-solid fa-plug-circle-exclamation"></i><p>Don't unplug the device and keep this tab open.</p></div>
                            </section>

                            <section data-step="done" class="fl-center" hidden>
                                <i class="fa-solid fa-circle-check"></i>
                                <h3 tabindex="-1">All done!</h3>
                                <p data-for="flash">The new firmware is on your device.</p>
                                <p data-for="restore">Your backup is on the device again.</p>
                                <p data-for="backup">The backup is in your downloads folder. <span data-for="esp">It can contain your Wi-Fi password, so don't share it.</span></p>
                                <p data-for="esp">The device should start by itself. If it doesn't, switch it off and on.</p>
                                <p data-for="stm32">If the tuner doesn't show up on your computer, make sure the BOOT pin is not shorted anymore and plug it in again.</p>
                                <div class="fl-buttons">
                                    <button type="button" class="btn-small" data-go="device">Back to start</button>
                                </div>
                            </section>

                            <section data-step="error" class="fl-center" hidden>
                                <i class="fa-solid fa-circle-xmark"></i>
                                <h3 tabindex="-1">Something went wrong</h3>
                                <p id="fl-error"></p>
                                <p id="fl-incomplete" hidden>The firmware on the device is incomplete now, so it won't start until you flash it again. The device is <strong>not broken</strong>, flashing mode always works.</p>
                                <div class="fl-buttons">
                                    <button type="button" class="btn-small btn-second" data-go="device">Start over</button>
                                    <button type="button" class="btn-small" data-go="connect"><i class="fa-solid fa-rotate-right"></i>Try again</button>
                                </div>
                            </section>

                            <div id="fl-backup" class="box note" hidden><i class="fa-solid fa-box-archive"></i><p>Backup of what was on the device: <a class="color-main">download the file</a></p></div>
                            <details id="fl-log" class="box" hidden><summary>Technical details</summary><pre></pre></details>
                        </div>
                        <script type="module" src="/js/flasher.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/flasher.js') ?>"></script>

                        <h3 class="color-main">Supported firmwares</h3>
                        <ul class="text-left">
                            <li><strong>FM receivers:</strong> <a href="https://github.com/PE5PVB/TEF6686_ESP32" target="_blank" class="color-main">TEF6686_ESP32</a> by PE5PVB, straight from its GitHub releases.</li>
                            <li><strong>DAB receivers:</strong> <a href="https://github.com/PE5PVB/SI4684-DAB-Receiver" target="_blank" class="color-main">SI4684-DAB-Receiver</a> by PE5PVB, also from its GitHub releases.</li>
                            <li><strong>Headless TEF receivers:</strong> <a href="https://github.com/kkonradpl/fm-dx-tuner" target="_blank" class="color-main">FM-DX Tuner</a> by Konrad Kosmatka, built from <a href="https://github.com/AmateurAudioDude/FM-DX-Tuner/tree/bacbcabdb939d02d57df07b60b6c9f8153e6daa0" target="_blank" class="color-main">the AAD3 version</a> by AmateurAudioDude with its <code>tef-headless</code> preset, the I2C pins set to PB9 (SDA) and PB8 (SCL), and <a href="/data/firmware/headless-tef.patch" class="color-main">a small change</a> so it also works without the 8 MHz crystal. The portable FM receivers use <a href="https://github.com/kkonradpl/fm-dx-tuner/tree/1d42b755e31796f0ebbbe8658ab90342ee8e9395" target="_blank" class="color-main">the original source</a> with its default settings and <a href="/data/firmware/fm-dx-tuner-esp32.patch" class="color-main">a small fix</a> that detects the right crystal.</li>
                        </ul>
                        <hr>
                        <?php $author = 'Marek Farkaš (Noobish)'; $donate = 'noobish'; include $_SERVER['DOCUMENT_ROOT'] . '/includes/author.php'; ?>
                    </div>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
