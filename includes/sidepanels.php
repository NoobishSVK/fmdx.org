<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/tools/bmac.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/tools/get_muf.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/tools/get_counts.php';
$muf = get_muf();
?>

<aside>
    <div class="panel panel-small link-external">
        <h2>Webservers online</h2>
        <div class="text-big text-center text-bold"><?= get_webserver_count() ?></div>
        <a href="https://servers.fmdx.org" target="_blank"><div class="link-external-button"><i class="fa-solid fa-chevron-right p-5"></i></div></a>
    </div>

    <div class="panel panel-small">
        <h2>Community</h2>
        <div class="community">
            <?php foreach (['Discord' => [get_discord_members(), 'members'], 'Facebook' => [get_facebook_followers(), 'followers']] as $name => [$count, $unit]): ?>
            <a href="<?= $community[$name] ?>" target="_blank">
                <i class="fa-brands fa-<?= strtolower($name) ?> text-medium color-main"></i>
                <?php if ($count !== '?'): ?>
                <span class="text-medium text-bold"><?= htmlspecialchars($count) ?></span>
                <?php endif; ?>
                <span class="color-gray"><?= $name ?><?= $count !== '?' ? " $unit" : '' ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="panel panel-small">
        <h2>Sporadic E Status</h2>
        <table>
            <tbody>
                <?php foreach (['EU' => 'europe', 'NA' => 'north_america', 'AU' => 'australia'] as $label => $region): ?>
                <tr>
                    <td class="text-bold" style="padding-right: 10px;"><?php echo $label; ?></td>
                    <td style="padding-top: 4px;">
                        <?php if (isset($muf[$region])): $active = $muf[$region]['max_frequency'] !== 'No data'; ?>
                        <p class="m-0">
                            <span class="m-right-15 color-<?php echo $active ? 'main' : 'red'; ?>"><i class="fa-solid fa-<?php echo $active ? 'check' : 'xmark'; ?>"></i></span>
                            <?php if ($active): ?>
                            <span class="color-main">up to <?php echo $muf[$region]['max_frequency']; ?> MHz</span>
                            <span class="text-small color-gray"><?php echo $muf[$region]['last_log']; ?></span>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="font-size: 14px" class="text-center"><a href="https://fmlist.org" target="_blank"><span class="color-main">[ </span>Data from FMLIST.org<span class="color-main"> ]</span></a></p>
    </div>

    <div class="panel panel-small text-center">
        <h2>Supporters</h2>
        <p>FMDX.org thrives thanks to you!</p>
        <p class="text-bold m-0" style="font-size: 20px"><?php echo date('F Y');?></p>
        <p class="m-0"><?php echo $total_amount?></p>
        <br>
        <a href="https://buymeacoffee.com/fmdx" target="_blank"><button class="btn-small m-auto">Support us</button></a>
        <p style="font-size: 14px"><a href="/supportus.php"><span class="color-main">[ </span>How we use your donations<span class="color-main"> ]</span></a></p>
    </div>
	
	    <div class="panel panel-small">
        <h2>FMDX Sponsors</h2>
        <p class="m-5 text-center">
            <a href="https://rebit.sk" target="_blank"><img src="/img/rebit_logo.png" width="90%" alt="REBIT"></a>
        </p>
    </div>

    <div class="panel panel-small">
        <h2>Partner communities</h2>
        <p class="m-5">
            <a href="https://fmlist.org" target="_blank"><img src="http://fmlist.org/favicon.ico" width="14" height="14" alt="FMLIST Logo"> FMLIST <span class="color-gray text-small">fmlist.org</span></a>
        </p>
        <p class="m-5">
            <a href="https://radiodx.pl" target="_blank"><img src="https://radiodx.pl/wp-content/uploads/2026/01/cropped-favicon-150x150.png" width="14" height="14" alt="FMLIST Logo"> RadioDX.pl - DX Hunters <span class="color-gray text-small">radioddx.pl</span></a>
        </p>
        <p class="m-5">
            <a href="https://dx.cz" target="_blank">🇨🇿 Czechoslovak DX Club <span class="color-gray text-small">dx.cz</span></a>
        </p>
        <p class="m-5">
            <a href="https://wtfda.org" target="_blank">🇺🇸 WTFDA (DX Association) <span class="color-gray text-small">wtfda.org</span></a>
        </p>
        <p class="m-5">
            <a href="https://discord.gg/SFnY2EgM3v" target="_blank"><img src="https://i.imgur.com/xWbHxVg.png" width="14" height="14" alt="RF Rendezvous Logo"> RF Rendezvous <span class="color-gray text-small">Discord</span></a>
        </p>
    </div>

    <div class="panel panel-small">
        <h2>Useful links</h2>
        <p class="m-5">
            <a href="https://maps.fmdx.org" target="_blank">FM-DX Transmitter Map <span class="color-gray text-small">maps.fmdx.org</span></a>
        </p>
        <p class="m-5">
            <a href="https://www.dxinfocentre.com/tropo.html" target="_blank">Tropo Map [Hepburn] <span class="color-gray text-small">dxinfocentre.com</span></a>
        </p>
        <p class="m-5">        
            <a href="https://tropo.f5len.org/forecasts-for-europe/" target="_blank">Tropo Map [F5LEN] <span class="color-gray text-small">f5len.org</span></a>
        </p>
    </div>
</aside>
