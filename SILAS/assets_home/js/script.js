// event saat link klik page
$('.page-scroll').on('click', function (e) {
    
    // ambil isi href
    var tujuan = $(this).attr('href');
    // tangkap elemen yang bersangkutan
    var elementTujuan = $(tujuan);
    
    // cek apakah elementTujuan ada
    if (elementTujuan.length) {
        // pindahkan scroll
        $('html, body').animate({
            scrollTop: elementTujuan.offset().top - 50
        }, 1000); // durasi animasi dalam milidetik
    }
    
    e.preventDefault();
});

//parallax

$(window).on('load', function () {
    $('.pkiri').addClass('pmuncul');
    $('.pkanan').addClass('pmuncul');
});

$(window).scroll(function () {
    //jumbotron

    var wScroll = $(this).scrollTop();
    
    $('.jumbotron img').css({
        'transform': 'translate(0px, '+ wScroll/4 +'px)'
    });
    $('.jumbotron h1').css({
        'transform': 'translate(0px, '+ wScroll/4 +'px)'
    });
    $('.jumbotron p').css({
        'transform': 'translate(0px, '+ wScroll/4 +'px)'
    });
});
