$(document).ready(function(){
    //Datetimepicker
    $('#post_date, .d_picker, .calendar_field').datetimepicker({
        dateFormat: 'yy-mm-dd',
        timeFormat: 'HH:mm:ss',
        stepHour: 1,
        stepMinute: 1,
        stepSecond: 1,
        currentText: langs.now,
        closeText: langs.close,
        timeText: langs.date,
        hourText: langs.hour,
        minuteText: langs.minute,
        secondText: langs.second,
        dayNamesMin: langs.day_min_names,
        monthNames: langs.month_names,
        firstDay: 1
    });

    //moxman
    tinymce.init({
        selector: ".mceEditor",
        theme: "modern",
        language : langs.lang,
        height : 300,
        plugins: [
            "advlist autolink lists link image charmap print preview hr anchor pagebreak",
            "searchreplace wordcount visualblocks visualchars code fullscreen",
            "insertdatetime media nonbreaking save table contextmenu directionality",
            "emoticons template paste textcolor moxiemanager"
        ],
        toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
        toolbar2: "print preview media | forecolor backcolor ",
        image_advtab: true,
    });

    //post featured
    $('.post_featured').click(function(){
        moxman.browse({
            title: "File manager",
            fields: "post_featured",
            no_host: true,
            view: "thumbs",
            path: langs.old_data,
            oninsert: function(args) {
                $(".post_featured_box").show();
                $(".post_main_pic").attr("src", args.focusedFile.url);
            }
        });
    });

    //delete post featured
    $(".delete_post_featured").on("click", function(){
        $(".post_featured_box").hide();
        $(".post_main_pic").attr("src", "");
        $(".post_featured").val("");
    });

    //post file
    $('.post_file').click(function(){
        moxman.browse({
            title: "File manager",
            fields: "post_file",
            no_host: true,
            view: "files",
            path: 'Fayıllar',
            oninsert: function(args) {
                $(".post_file_box").show();
                $(".post_other_file").attr("href", args.focusedFile.url);
            }
        });
    });

    //delete post file
    $(".delete_post_file").on("click", function(){
        $(".post_file_box").hide();
        $(".post_other_file").attr("href", "");
        $(".post_file").val("");
    });

});
