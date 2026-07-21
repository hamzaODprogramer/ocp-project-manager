<?php 
    require_once('../../../classes/notification.php'); 
    $notifications = Notification::SHOW_ADMIN();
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
    <ul class="dropdown-menu animated bounceIn" >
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
        <ul class="menu sm-scrol" id="all_notification">
            <?php foreach($notifications as $notification){ ?>
            <li>
                <a href="#">
                    <abbr style="outline: none;" title="<?= $notification->message ?>" ><i class="<?= $notification->icon ?>"></i> <?= $notification->message ?></abbr>
                </a>
            </li>
            <?php } ?>
        </ul>
        <li class="footer" id="delete_notification">
			<a onclick="delete_notification()" href="#"><i class="fa fa-trash" aria-hidden="true"></i><small>Effacer toutes les notifications</small></a>
		</li>
        </li>
    </ul>
</li>
<script>
    function delete_notification(){
        document.getElementById('all_notification').innerHTML = "";
        document.getElementById('delete_notification').style.display = "none";
        $.ajax({
            type: "GET",
            url: "../../../controllers/C_DELETE_notification_admin.php",
        });
    }
</script>
