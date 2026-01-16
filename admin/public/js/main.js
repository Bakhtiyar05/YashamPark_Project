function alert_func(e, t, a) {
    t = "undefined" == typeof t ? langs.error : t, a = "undefined" == typeof a ? "error" : a, swal({
        title: t,
        text: e,
        type: a,
        confirmButtonText: langs.close,
        closeOnConfirm: !0,
        closeOnCancel: !0,
        allowOutsideClick: !0
    })
}
$(window).on("load", function() {
    $(".loading").fadeOut()
}), $(document).ready(function() {
    $(".selectpicker").selectpicker({
        liveSearch: !0
    }), $(".delete_category").on("click", function() {
        var e = $(this),
            t = e.data("type");
        return swal({
            title: '<span style="color:#d9534f;">"' + e.data("title") + '"</span> <br/>' + langs.modal_ask,
            html: !0,
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#95b75d",
            confirmButtonText: langs.yes,
            cancelButtonText: langs.no,
            closeOnConfirm: !1,
            closeOnCancel: !0,
            allowOutsideClick: !0,
            animation: "slide-from-top"
        }, function(a) {
            a && (ajax_func(), $.ajax({
                url: BASE_URL + "/ajax/ajax.php",
                type: "POST",
                dataType: "json",
                data: {
                    id: e.data("id"),
                    category: 1,
                    token: $("#token").val()
                },
                success: function(e) {
                    e.ok && (window.location = BASE_URL + "/?cont=category&act=all&type=" + t)
                }
            }))
        }), !1
    }), $("#nestable").change(function() {
        ajax_func(), $.ajax({
            url: BASE_URL + "/ajax/ajax.php",
            type: "POST",
            dataType: "json",
            data: {
                jsondata: $("#nestable").nestable("serialize"),
                nestable: 1,
                metas: 1,
                token: $("#token").val()
            },
            success: function(e) {
                e.ok
            }
        })
    }), $(".avatar").click(function() {
        moxman.browse({
            title: "File manager",
            fields: "avatar",
            no_host: !0,
            view: "thumbs",
            path: langs.old_users,
            oninsert: function(e) {
                $(".post_featured_box").show(), $(".post_main_pic").attr("src", e.focusedFile.url)
            }
        })
    });
    var e = $("#username");
    e.on("change", function() {
        $.ajax({
            url: BASE_URL + "/ajax/user.php",
            type: "POST",
            dataType: "json",
            data: {
                username: $(this).val(),
                edit: $("#user_edit").val(),
                user_id: $("#user_id").val(),
                token: $("#token").val()
            },
            success: function(t) {
                t.ok && e.val(t.ok)
            }
        })
    }), $("form[id^='validate']").validationEngine({
        promptPosition: "bottomLeft"
    }), $(".status").checkboxpicker(), $(".select").selectpicker({
        liveSearch: !0
    })
});