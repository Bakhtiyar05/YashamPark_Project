$(document).ready(function(){
    //datatable
    $("#datatable").dataTable({
        "iDisplayLength": 25,
        "bProcessing": true,
        /*"bServerSide": true,*/
        /*"sAjaxSource": "index.php?cont=post&type=1",*/
        "aoColumns": [
            { "bSortable": true },
            { "bSortable": false },
            { "bSortable": true },
            { "bSortable": true },
            { "bSortable": true },
            { "bSortable": true },
            { "bSortable": false }
        ],
        "oLanguage": {
            "sLengthMenu": "Göstər _MENU_",
            "sSearch": "",
            "sSearchPlaceholder" : "Axtar...",
            "sLoadingRecords" : "Yüklənir...",
            "oPaginate" : {
                "sFirst" : "Birinci",
                "sNext" : "İrəli",
                "sPrevious" : "Geri",
                "sLast" : "Sonuncu"
            }
        }
    });
    //datatable

    /* table check all */
    var post_check=true;
    $("#check_all").click(function(){
        var check_all_prop;
        if(post_check==true){
            post_check=false;
            check_all_prop=true;
        }else{
            post_check=true;
            check_all_prop=false;
        }

        $(".post_check").prop("checked", check_all_prop);
    })
});
