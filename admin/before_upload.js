/**/
$('#images').on('change', function() {
    //Get count of selected files
    var countFiles = $(this)[0].files.length;
    var imgPath = $(this)[0].value;
    var extn = imgPath.substring(imgPath.lastIndexOf('.') + 1).toLowerCase();
    var image_holder = $('#images_list');
    //image_holder.empty();

    if (extn == "gif" || extn == "png" || extn == "jpg" || extn == "jpeg") {
        if (typeof(FileReader) != "undefined") {

            if(image_holder.find('li').length<8){
                for (var i = 0; i < countFiles; i++)
                {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        /*$('<img />', {
                         'src': e.target.result,
                         'class': 'thumb-image'
                         }).appendTo(image_holder);*/

                        $(image_holder).append('<li class=\'uploaded\' ><img src=\''+e.target.result+'\'  /><button type=\'button\' class=\'remove_g_img\'></button></li>');

                    }
                    image_holder.show();
                    reader.readAsDataURL($(this)[0].files[i]);
                }
            }else{ alert('Maxsimum 8 eded'); }


        } else {
            alert("This browser does not support FileReader.");
        }
    } else {
        alert("Pls select only images");
    }
});


