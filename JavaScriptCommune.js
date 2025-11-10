function getcommune(val) {
    $.ajax({
        type: "POST",
        url: "getcommune.php", 
        data: 'typeactivite=' +val ,
        success: function (data) {
            $("#commune").html(data);
        }
    });
}