const url = $('#url').val();
const ajaxURL = $('#ajax_url').val();
$(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': $('meta[name="_token"]').attr('content'),
        }
    });
});
// CKEDITOR.replace('description');
// $('.editor1').each(function () {
//         CKEDITOR.replace($(this).prop('id'));
// });
//CKEDITOR.replace('product-feature-detail');
$('body').on('click', '#add-feature', function (e) {

    var size = $(".feature-content").find('.form-group').length + 1,
        content = $('.feature-to-clone > .form-group'),
        element = null,
        element = content.clone();
    var editorId = 'product-feature-detail' + size;
    element.attr('id', 'rec-' + size);
    element.find('.remove-itinerary').attr('data-id', size);
    element.appendTo('.feature-content');
    element.find('textarea').attr({ "id": editorId });
    element.find('span.sn').html(size);
    window.ckid = editorId;
    editor = CKEDITOR.replace(editorId)
    editor.addCommand("mySimpleCommand", {
        exec: function (edt) {
            loadMediaModel("tests", true, '#' + editorId);
        }
    });
    editor.ui.addButton('SuperButton', {
        label: "Click me",
        command: 'mySimpleCommand',
        toolbar: 'insert',
        icon: 'https://avatars1.githubusercontent.com/u/5500999?v=2&s=16'
    });
    element.find('.sn').html(size);
})

$('body').on('click', '.remove-itinerary', function (e) {
    e.preventDefault();
    var id = $(this).attr('data-id');
    $('#rec-' + id).remove();
    $(".feature-content").find('.form-group').each(function (index) {
        $(this).find('span.sn').html(index + 1);
    });
})

$(document).ready(function () {
    $('.product-category').select2();
    $('.multiple-category').select2();
    $('.multiple-brand').select2();
    $(".product-colors").select2({
        tags: true,
        tokenSeparators: [',', ' ']
    })
    $(".product-size").select2({
        tags: true,
        tokenSeparators: [',', ' ']
    })

});

$(function () {
    $('input[name="date_of_expiry"]').daterangepicker({
        timePicker: true,
        singleDatePicker: true,
        showDropdowns: true,
        minYear: 1901,
        maxYear: parseInt(moment().format('YYYY'), 10),
        locale: {
            format: 'Y-MM-DD H:MM'
        }
    });
});

//var inputname, multiple;

function loadMediaModel(name, mul = false, toappend) {
    $('.insert').attr("data-toappend", toappend);
    if (mul == true) {
        $('#library').find('.media-wraper .media-manager-image').attr({ 'type': 'checkbox' });
        $('#library').find(".media-wraper .media-manager-image").prop("checked", false);
        $(".modal-body").attr('data-loader', 'checkbox');
    } else {
        $('#library').find('.media-wraper .media-manager-image').attr({ 'type': 'radio' });
        $('#library').find('.media-wraper .media-manager-image').prop("checked", false);
        $(".modal-body").attr('data-loader', 'radio');
    }
    $('#media-modal').modal('show');
    window.inputname = name;
    window.multiple = mul;
    //return  mul;
}


var mediaModal = $('#media-modal'),
    library = $('#library');


//    });
$(document).on('click', '.insert', function (e) {
    let container = $('.insert').attr("data-toappend");

    var checkboxes = library.find('.media-wraper .media-manager-image');
    checkboxes.each(function (i, el) {
        if (el.checked) {
            var imageId = $(el).parent().parent().data('image-id');
            var imgSrc = $(el).parent().parent().children('img').attr('src');

            //template
            var template = '<div class="product-img">' +
                '<input type="hidden" name="' + window.inputname + '" value="' + imageId + '">' +
                '<img src="' + imgSrc + '" />' +
                '<a href="#" class="btn btn-xs btn-danger remove">' +
                '<span data-feather="delete"></span></a>' +
                '</div>';
            //append
            if (multiple == true) {
                $(el).prop('checked', false);
                //var container = $('.insert').data("toappend");

                $('.product-images').append(template);
            }
            else {
                // var contain = $('.insert').data("toappend");
                $(container).empty('.product-img').append(template);
            }

        }
    });
    //hide modal
    mediaModal.modal('hide');
    feather.replace();

});

var newtypes;

$('body').on('click', '.mtype', function (e) {
    newtypes = $(this).data('mtype');
});


$('.media-image-manager').scroll(function () {
    if ($(this).scrollTop() + $(this).innerHeight() >= this.scrollHeight) {
        let newtype = $('.modal-body').data('loader');
        let minimum = $('.last-image-id').val();
        if (minimum > 1) {
            $.ajax({
                url: `${url}/dashboard/media/ajax`,
                method: "POST",
                data: { action: 'load_more', id: minimum, newtype: newtype },
                dataType: "text",
                success: function (data) {
                    ready = false;
                    var str = "";
                    var obj = JSON.parse(data)
                    $('.last-image-id').val(obj.min['last-id'])
                    for (var ii in obj.images) {
                        str += `<div class="col-6 col-md-4 col-lg-4 col-xl-3 image-container">`
                        str += `<div class="single-image" data-image-id="${obj.images[ii].id}">`;
                        str += `<img src="${url}/${obj.images[ii].folder_path}/${obj.images[ii].image}">`;
                        str += ` <div class="media-wraper mt-2">
                    <input type="${newtypes}"  name="images-check" class="media-manager-image">
                    <a href="javascript:void(0);" data-feather="delete" class="align-middle me-2 remove-image" data-id="${obj.images[ii].id}"></a>
                    </div>
                    </div></div>`;
                    }
                    $("#load-data").append(str);
                    feather.replace();
                },
            });
        }
    }
});


Dropzone.options.dropzoneForm = {
    acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
    success: function (file, response) {
        var type = $(".modal-body").data('loader');
        var str = "";
        var obj = JSON.parse(response);
        if (!obj.error) {
            str += `<div class ="col-6 col-md-4 col-lg-4 col-xl-3 image-container"><div class="single-image" data-image-id="${obj.id}">`;
            str += `<img src="${url}/${obj.folder_path}/${obj.image}">`;
            str += ` <div class="media-wraper mt-2">
           <input type="${type}" class="media-manager-image">
           <a href="javascript:void(0);" data-feather="delete" class="align-middle me-2 remove-image" data-id="${obj.id}"></a>
           </div>
           </div></div>`;
            $("#load-data").prepend(str);
            feather.replace();
        }
        else {
            alert('Image not uploaded');
        }
    }
};


$("body").on('click', '.remove', function (e) {
    e.preventDefault();
    $(this).parent().fadeOut('100', function () {
        $(this).remove();
    });
});

$(document).on('click', '.remove-image', function (e) {
    e.preventDefault();
    let imageid = $(this).data('id');
    let image = $(this).closest('.image-container');
    question = confirm('Delete Image');
    if (question) {
        $.ajax({
            url: `${url}/dashboard/media/${imageid}`,
            type: 'delete',
            dataType: "text",
            success: function (response) {
                response = $.parseJSON(response);
                if (response.success != '' && response.success != undefined) {
                    alert(response.success);
                    // image.fadeOut('slow');
                    image.fadeOut('slow');
                }
                else {
                    alert('Error');
                }
            }
        });
    }
    else {
        return false;
    }
});

// $("body").on('change', '#link_from', function (e) {
//     let dbname = $(this).val()
//     $.ajax({
//         url: `${url}/dashboard/menu/ajax`,
//         method: "GET",
//         data: { action: dbname },
//         dataType: "json",
//         success: function (data) {
//             $('#linkto').empty();
//             $('#linkto').append('<option value="">Select</option>');
//             $.each(data, function(key, value){
//             $('#linkto').append('<option value="'+ [value.id,value.title]+'">' + value.title+ '</option>');
//         });
//         }
//     });
// });
$('#link_type').change(function () {
    if ($(this).val() == 0) {
        $('#internal_link_group').slideDown("slow");
        $('#external_link_group').slideUp("slow");
    } else {
        $('#external_link_group').slideDown("slow");
        $('#internal_link_group').slideUp("slow");
    };
});

function linkfrom(Obj, dlink = null) {
    let dbname = Obj.val()
    $.ajax({
        url: `${url}/dashboard/menu/ajax`,
        method: "GET",
        data: { action: dbname },
        dataType: "json",
        success: function (data) {
            var str = "";
            $('#linkto').empty();
            $('#linkto').append('<option value="">Select</option>');
            $.each(data, function (key, value) {
                str += `<option value="${value.id}${',' + value.title}"`;
                if (dlink == value.id) {
                    str += `selected="selected"`;
                }
                str += `>${value.title} </option>`;

            });
            $('#linkto').append(str);

        }
    });
}

$("#datatables-reponsive").DataTable({
    "ordering": false
});


$("#tablecontents").sortable({

    items: "tr",

    cursor: 'move',

    opacity: 0.6,

    update: function () {

        sendOrderToServer();

    }

});


$(".dd-list").sortable({

    update:function(event,ui){
        $(this).children().each(function(index){        
            if($(this).attr('data-position') !=(index+1)){
                $(this).attr('data-position',(index+1)).addClass('updated')
            }
        });
        saveNewPositions();

    }



});


function saveNewPositions()
{
    var positions=[];
    $('.updated').each(function(){
        positions.push([$(this).attr('data-id'),$(this).attr('data-position')]);
        $(this).removeClass('updated');
    });        
    $.ajax({
        url: `${url}/dashboard/menu/order`,
        type:'POST',
        data:{update:1,menu_order:positions},
        success:function(response)
        {
            console.table(response);
        console.log(positions);

        }
    })
}
function sendOrderToServer() {

    var order = [];


    $('tr.row1').each(function (index, element) {

        order.push({

            id: $(this).attr('data-id'),

            position: index + 1

        });

    });


    $.ajax({

        type: "POST",

        dataType: "json",

        url: `${ajaxURL}`,

        data: {

            order: order,

            //  _token: token

        },

        success: function (response) {
            if (response.status == "200") {
                $('.card-header').empty().append(`<div class="alert alert-success alert-dismissible" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-message">
                <strong>Hello there!</strong> Update is Successful!
            </div>
        </div>`
                );

            } else {


            }

        }

    });

}

