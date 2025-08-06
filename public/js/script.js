//$('.dropdown-toggle').dropdown()

$(".dropdown-toggle").on("click", function () {
    $(this).parent().find(".dropdown-menu").first().toggleClass("show");
});

$(document).ready(function () {
    $(".has-megamenu a:not(:first)")
        .removeClass("dropdown-toggle")
        .removeAttr("data-bs-toggle");
});

// window.onload = function () { window.jQuery ? $(document).ready(function () { $(".sidebarNavigation .navbar-collapse").hide().clone().appendTo("body").removeAttr("class").addClass("sideMenu").show(), $("body").append("<div class='overlay'></div>"), $(".navbar-toggle").on("click", function () { $(".sideMenu").addClass($(".sidebarNavigation").attr("data-sidebarClass")), $(".sideMenu, .overlay").toggleClass("open"), $(".overlay").on("click", function () { $(this).removeClass("open"), $(".sideMenu").removeClass("open") }) }), $(window).resize(function () { $(".navbar-toggle").is(":hidden") ? $(".sideMenu, .overlay").hide() : $(".sideMenu, .overlay").show() }) }) : console.log("sidebarNavigation Requires jQuery") };
$(document).ready(function () {
    $(".home-carousels").slick({
        arrows: true,
        loop: false,
        nextArrow:
            '<i class="icon fas fa-chevron-right  fa-lg nextArrowBtn"></i>',
        prevArrow:
            '<i class="icon fas fa-chevron-left fa-lg prevArrowBtn"></i>',
    });
    $(".trending-list").slick({
        arrows: true,
        loop: false,
        slidesToShow: 5,
        nextArrow:
            '<div class="nextArrowBtn"><i class="icon fas fa-chevron-right  fa-lg "></i></div>',
        prevArrow:
            '<div class="prevArrowBtn"><i class="icon fas fa-chevron-left fa-lg "></i></div>',
    });
    $(".deal-list").slick({
        arrows: true,
        loop: false,
        dots: true,
        slidesToShow: 2,
        nextArrow:
            '<div class="nextArrowBtn"><i class="icon fas fa-chevron-right  fa-lg "></i></div>',
        prevArrow:
            '<div class="prevArrowBtn"><i class="icon fas fa-chevron-left fa-lg "></i></div>',
    });
    $(".featured-category").slick({
        arrows: true,
        loop: false,
        slidesToShow: 4,
        nextArrow:
            '<div class="nextArrowBtn"><i class="icon fas fa-chevron-right  fa-lg "></i></div>',
        prevArrow:
            '<div class="prevArrowBtn"><i class="icon fas fa-chevron-left fa-lg "></i></div>',
    });

    $("#slider-product").slick({
        arrows: true,
        dots: false,
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 2,
        adaptiveHeight: true,
        vertical: true,
        nextArrow:
            '<div class="nextArrowBtn"><i class="icon fas fa-chevron-right  fa-lg "></i></div>',
        prevArrow:
            '<div class="prevArrowBtn"><i class="icon fas fa-chevron-left fa-lg "></i></div>',
    });
});
$(document).click(function () {
    $(".autosearch").empty();
    $(".autosearch-wrap").hide();
});
$("#search").on("click", function () {
    $(".autosearch").empty();
    $(".autosearch-wrap").show();
});
let timeout = null;
let category = "";
let query = "";
$("#search-category").on("change", function () {
    category = $(this).val();
    headerSearch();
});
$("#header-search").on("input", function () {
    query = $(this).val();
    headerSearch();
});

function headerSearch() {
    if (query.length >= 3) {
        clearTimeout(timeout);
        $(".autosearch")
            .empty()
            .append(
                '<li class="text-center"><a class="spinner-border spinner-border-sm text-primary mr-2" role="status"><span class="sr-only">Loading...</span></a></li>'
            );
        $(".autosearch-wrap").show();
        timeout = setTimeout(() => {
            $.ajax({
                url: ajax_url,
                method: "GET",
                data: { action: "search", term: query, category: category },
                dataType: "json",
                success: function (data) {
                    var str = "";
                    if (data.length == 0) {
                        str +=
                            '<li class="text-center"><a>' +
                            "No Product Found" +
                            "</a></li>";
                        $(".autosearch").empty().append(str);
                        $(".autosearch-wrap").show();
                    } else {
                        for (var ii in data) {
                            str += `<li><a href="${data[ii].permalink}">${data[ii].title}</a></li>`;

                            $(".autosearch").empty().append(str);
                            $(".autosearch-wrap").show();
                        }
                    }
                },
            });
        }, 1000);
    } else {
        $(".autosearch-wrap").hide();
    }
    $("#search-query").submit(function (e) {
        if ($("#header-search").val().length < 3) {
            var str = "";
            str +=
                '<li class="text-center">' +
                "3 or more characters required" +
                "</li>";
            $(".autosearch").empty().append(str);
            $(".autosearch-wrap").show();
        }
        e.preventDefault();
    });
}

$(document).ready(function () {
    $("#slider-product .img-preview").on("click", function () {
        var image_url = $(this).find("img").data("img");
        $(".slider-load a")
            .prop("href", "javascript:void(0)")
            .css("display", "none");
        $(".slider-load img").prop("src", image_url);
        $(".slider-load img").data("zoom-image", image_url);
        $(".slider-load a").fadeIn("slow");
        $(".lily_zoom").ezPlus({
            zoomType: "lens",
            lensShape: "round",
            lensSize: 200,
        });
    });
});

$(".lily_zoom").ezPlus({
    zoomType: "lens",
    lensShape: "round",
    lensSize: 200,
});

$("body").on("click", ".plus", function (e) {
    let qty = $(".qty").val();
    $(".qty").attr("value", parseInt(qty) + 1);
});
$("body").on("click", ".minus", function (e) {
    let qty = $(".qty").val();
    qty = parseInt(qty) - 1;
    qty = qty < 1 ? 1 : qty;
    $(".qty").attr("value", qty);
});

$(".remove-cart-product").on("click", function () {
    $.ajax({
        url: ajax_url,
        method: "get",
        data: { action: "cart-remove", permalink: $(this).data("permalink") },
        dataType: "json",
        success: function (data) {
            alert("remove cart");
        },
    });
});
