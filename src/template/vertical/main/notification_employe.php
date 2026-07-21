<?php 
    require_once('../../../classes/notification.php'); 
    $notifications         = Notification::SHOW_EMPLOYE();
    $notifications_private = Notification::SHOW_EMPLOYE_BY_CIN($_SESSION['cin']);
?>
<style>
    /* Remove the outline on abbr elements */
    abbr[title] {
        border-bottom: none !important;
        cursor: inherit !important;
        text-decoration: none !important;
    }

</style>
<li class="dropdown notifications-menu btn-group">
    <a href="#" class="waves-effect waves-light btn-primary-light svg-bt-icon bg-transparent" data-bs-toggle="dropdown" title="Notifications">
        <i data-feather="bell"></i>
        <div class="pulse-wave"></div>
    </a>
    <ul class="dropdown-menu animated bounceIn">
        <li class="header">
        <div class="p-20">
            <div class="flexbox">
                <div>
                    <h4 class="mb-0 mt-0">Notifications</h4>
                </div>
            </div>
        </div>
        </li>
        <li>
        <!-- inner menu: contains the actual data -->
        <ul class="menu sm-scrol">
            <?php foreach($notifications as $notification){ ?>
            <li>
                <a href="#">
                    <abbr style="outline: none;" title="<?= $notification->message ?>" ><i class="<?= $notification->icon ?>"></i> <?= $notification->message ?></abbr>
                </a>
            </li>
            <?php } ?>
            <?php foreach($notifications_private as $notification){ ?>
            <li>
                <a href="#">
                    <abbr style="outline: none;" title="<?= $notification->message ?>" ><i class="<?= $notification->icon ?>"></i> <?= $notification->message ?></abbr>
                </a>
            </li>
            <?php } ?>
        </ul>
        </li>
    </ul>
</li>
