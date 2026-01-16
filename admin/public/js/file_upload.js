$(document).ready(function(){

    $(".gallery").each(function(){
        var bu=$(this),
            bu_id=bu.attr("id"),
            key=bu.data("key");

        bu.sortable({
            items: '.gallery-item',
            animated: true,
            tolerance: "pointer",
            containment : 'parent',
            update: function(e, ui) {

                bu.find(".gallery-item").each(function(i, elm) {
                    var element = $(elm),
                        elem_index=element.index("#"+bu_id+" .gallery-item");

                    element.find("input[type=hidden]").attr("name", "gallery_img_"+key+"["+elem_index+"]");
                });
            }
        });
    });



    $(".gallery_btns").on("change", function(){

        var form_data = new FormData(),
            this_key=$(this).data("key"),
            type=$("#post_type_"+this_key).val(),
            key=$("#post_key_"+this_key).val(),
            token=$("#token").val();

        if(Boolean($(this).prop('files').length)){
            ajax_func();



            for(var i=0; i<$(this).prop('files').length; i++){
                form_data.append('files[]',  $(this).prop('files')[i]);
            }

            form_data.append("type", type);
            form_data.append("key", key);
            form_data.append("token", token);


            $.ajax({
                url: BASE_URL+"/ajax/upload.php",
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'POST',
                success: function(cavab){
                    if(cavab){
                        var images="";

                        for(var i=0; i<cavab.length; i++){
                            images +="<div class='gallery-item hidden_gallery_"+cavab[i]['key']+"' >"
                                +"<input type='hidden' name='gallery_img_"+this_key+"[]' value='"+cavab[i]['img']+"' class='hidden_gallery_"+cavab[i]['key']+"'/>"
                                +"<a class='fancybox' rel='gallery_"+this_key+"' href='"+SITE_URL+'/'+cavab[i]['img']+"' >"
                                +"<div class='image hidden_gallery_"+cavab[i]['key']+"'>"
                                +"<img src='"+SITE_URL+'/'+cavab[i]['img']+"'/>"
                                +"<ul class='gallery-item-controls'>"
                                +"<li><span class='gallery-item-remove gallery_remove' data-num='"+cavab[i]['key']+"'><i class='fa fa-times'></i></span></li>"
                                +"</ul>"
                                +"</div>"
                                +"</a>"
                                +"</div>";
                        }

                        $("#links_"+this_key).append(images);


                    }

                    $(".gallery_remove").on("click", function(){
                        var num=$(this).data("num");
                        $(".hidden_gallery_"+num).remove();

                        return false;
                    });


                }
            });
        }
    });


    $(".gallery_remove").on("click", function(){
        var num=$(this).data("num");
        $(".hidden_gallery_"+num).remove();

        return false;
    });

});
