<?php
$data=showSecurity();
?>
<div class="gradient">
    <div class="top-header">
        <div class="logo">
                 <img class="logo-img" src="themes/oneorzero/images/logo.png">
                 <div class="app-name">
                     <h1>TTS</h1>
                     <h3>Version: 2.0</h3>
                     <h3><?= $_SERVER['SERVER_ADDR'];?></h3>
                 </div>
                 </div>
         <div class="right-top">
            <div class="top-menu">
            <?=$data[1]?>
            <?=$data[2]?>
            <?=$data[3]?>
            </div>
            <h2><span><?=OOZ_TXT_13?>: </span> <?=$data[0]?></h2>
        </div>
        <div class="main-menu">
            <ul>
                <li class="first-item"><?=$data[4]?></li>
                <li><?=$data[3]?></li>
                <li><?=$data[5]?></li>
                <li><?=$data[6]?></li>
                <li><?=$data[7]?></li>
                <li class="last-item"><?=$data[8]?></li>
            </ul>
        </div>
    </div>
 <div class="bottom-header-shadow"></div>
</div>
