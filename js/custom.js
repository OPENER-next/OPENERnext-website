var currentLanguage;

window.onload = function() 
{
  setCurrentLanguage();
  setLanguageSelector();
  currentPageHighlight();
  getImprint();
  getDatenschutz();
};

function currentPageHighlight()
{
  var currentPageObject = $('#' + currentPage);
  currentPageObject.addClass("active").parents(".dropdown").addClass("active");
}

function setCurrentLanguage() {
  var currentURL = window.location.href;
  currentLanguage = (currentURL.match("/de/")) ? ("de") : ("en");
  Cookies.set('lang', currentLanguage, { sameSite: 'strict' });
}

function setLanguageSelector() 
{
  if( currentLanguage == "en")
  {
    $('#languageToggleElement').html('Sprache ändern');
  }
  else 
  {
    $('#languageToggleElement').html('Change Language');
  }
}

function languageToggle() 
{
  if( currentLanguage == "en")
  {
    var newURL = window.location.href.replace("/en/","/de/");
  }
  else 
  {
    var newURL = window.location.href.replace("/de/","/en/");
  }
  window.location.replace(newURL);
}

function getImprint()
{
  if (currentPage == 'imprintPage') 
  {
    //$('#imprintTarget').load( imprintURL + ' main', function() { 
    $("#imprintTarget main h1:first").remove();
    $("#imprintTarget main hr").remove();
    $("#imprintTarget main h2").addClass("intro-text");
    $("#imprintTarget main h3").css({
        "text-transform": "none",
        "font-size": "18px"
    });
    $("#imprintTarget .col-xm-6").removeClass("col-xm-6").addClass("col-lg-6");
  }
}

function getDatenschutz()
{
  if (currentPage == 'datenschutzPage') 
  {
    //datenschutzURL = 'https://www.tu-chemnitz.de/tu/datenschutz.html';
    $("#datenschutzTarget main h1:first").remove();
    $("#datenschutzTarget main h2:first").remove();
    $("#datenschutzTarget main hr").remove();
    $("#datenschutzTarget main h3").addClass("intro-text");
    $("#datenschutzTarget .col-xm-6").removeClass("col-xm-6").addClass("col-lg-6");
  }
}

function toggleIcon(e) {
    $(e.target)
        .prev('.panel-heading')
        .find(".more-less")
        .toggleClass('glyphicon-plus glyphicon-minus');
}

/* Image Gallery */

  $(document).ready(function(){

    loadGallery(true, 'a.thumbnail');

    //This function disables buttons when needed
    function disableButtons(counter_max, counter_current){
        $('#show-previous-image, #show-next-image').show();
        if(counter_max == counter_current){
            $('#show-next-image').hide();
        } else if (counter_current == 1){
            $('#show-previous-image').hide();
        }
    }

    /**
     *
     * @param setIDs        Sets IDs when DOM is loaded. If using a PHP counter, set to false.
     * @param setClickAttr  Sets the attribute for the click handler.
     */

    function loadGallery(setIDs, setClickAttr){
        var current_image,
            selector,
            counter = 0;

        $('#show-next-image, #show-previous-image').click(function(){
            if($(this).attr('id') == 'show-previous-image'){
                current_image--;
            } else {
                current_image++;
            }

            selector = $('[data-image-id="' + current_image + '"]');
            updateGallery(selector);
        });

        function updateGallery(selector) {
            var $sel = selector;
            current_image = $sel.data('image-id');
            $('#image-gallery-caption').text($sel.data('caption'));
            $('#image-gallery-title').text($sel.data('title'));
            $('#image-gallery-image').attr('src', $sel.data('image'));
            disableButtons(counter, $sel.data('image-id'));
        }

        if(setIDs == true){
            $('[data-image-id]').each(function(){
                counter++;
                $(this).attr('data-image-id',counter);
            });
        }
        $(setClickAttr).on('click',function(){
            updateGallery($(this));
        });
    }
});

