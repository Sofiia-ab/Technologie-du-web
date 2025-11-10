function gettypeact(val) {
    $.ajax({
        type: "POST", //envoyer des informations
        url: "gettypeact.php", // à gettypeact.php
        data: 'activitegenerique=' + val , // le contenu à envoyer à activitegenerique, l'activité séléctionnée
        success: function (data) { 
            $("#typeactivite").html(data); // reçoit une réponse et met à jour le champ typeactivite
        }
    });
}
