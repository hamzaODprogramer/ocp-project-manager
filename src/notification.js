setInterval(function(){
    $(document).ready(function(){
        $.ajax({
            type: "GET",
            url: "../../../controllers/C_DISPLAY_LAST_notification_admin.php",
            dataType: "json",
            success: function (response) {
              console.log(document.title)
              if(1/*document.title == "Afficher les employés" || document.title == "Afficher les projets" || document.title == "Ajouter un employé" ||document.title == "Ajouter un projet" || document.title == "Gestion des comptes employés" || document.title == "Gestion de compte administrateur" || document.title == "tableau de bord"*/){
                var old_id = localStorage.getItem('id_notification');
                if (old_id == null) {
                  localStorage.setItem('id_notification', response[0]);
                  showNotification(response[1]);
                } else {
                  if (localStorage.getItem('id_notification') < response[0]) {
                    localStorage.setItem('id_notification', response[0]);
                    showNotification(response[1]);
                  }
                }
              }
            }
        });
    })
    
},4000)
Notification.permission