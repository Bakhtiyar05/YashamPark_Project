$(document).ready(function(){
    var title=$(".create_slug"),
        slug=$(".slug_input");

    function check_slug(bu, input){
        $(window).unbind(ajax_func());

        var link=$.trim(bu.val());
        var lang=bu.data('lang'),
            slug_input=$('#slug_'+lang);

        var data={
            'slug' : link,
            'type' : $("#data_type").val(),
            'edit' : $("#data_edit").val(),
            'token' : $("#token").val(),
            'lang' : lang
        };



        if(link!=''){
            $.ajax({
                url : BASE_URL+"/ajax/ajax.php",
                type : "POST",
                data : data,
                dataType: "json",
                cache: false,
                success: function(cavab){
                    slug_input.val(cavab.slug);
                }
            });

        }else{
            slug_input.val('');
        }
    }


    title.on("keyup delete paste cut", function(e){
        check_slug($(this), title);
    });

    slug.on("change", function(){
        check_slug($(this), slug);
    })
});