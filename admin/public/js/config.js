function ajax_func(){
    //ajax
    $(window).ajaxStart(function(){
        console.log('start');
        $("#noty_topRight_layout_container").remove();

        $("body").addClass("body_fixed");
        $(".ajax_loading_bg").show();

    }).ajaxSuccess(function(){
        console.log('complete');

        $("#noty_topRight_layout_container").remove();
        $("body").removeClass("body_fixed");
        $(".ajax_loading_bg").hide();


        noty({text: langs.update_success, layout: 'topRight', type: 'success'});

        setTimeout(function(){
            $("#noty_topRight_layout_container").remove();
        }, 3000);
    });

};