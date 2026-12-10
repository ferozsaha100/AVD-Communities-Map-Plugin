/* AVD Schools and Reviews — Admin JS */
jQuery(document).ready(function ($) {

  /* ══════════════════════════════════════════════════
     COLOR PICKERS
     wpColorPicker uses the Iris library — changes fire
     a custom 'iris-change' event, NOT a standard input
     event. We hook both to catch all updates.
  ══════════════════════════════════════════════════ */
  function initColorPickers( context ) {
    var $ctx = context ? $(context) : $(document);
    $ctx.find('.avdsr-color-picker').each(function () {
      if ( $(this).hasClass('wp-color-picker') ) return; // already init'd
      $(this).wpColorPicker({
        change: function ( event, ui ) {
          // Fire a synthetic event so live previews pick it up
          var name = $(event.target).attr('name');
          var val  = ui.color.toString();
          updatePreview( name, val );
        },
        clear: function () {}
      });
    });
  }

  // Init all pickers on load
  initColorPickers();


  /* ══════════════════════════════════════════════════
     LIVE PREVIEWS
     Called whenever any color picker changes.
  ══════════════════════════════════════════════════ */
  function updatePreview( name, val ) {
    // Around The Area live preview is handled by the colorMap block below.
    // No legacy preview elements in this plugin.
    void(name); void(val);
  }

  // Also catch direct hex typing in the text field
  $(document).on('input', '.avdsr-color-picker', function () {
    var val = $(this).val();
    if ( /^#[0-9a-f]{3,6}$/i.test(val) ) {
      updatePreview( $(this).attr('name'), val );
    }
  });


  /* ══════════════════════════════════════════════════
     SETTINGS TABS
     Re-initialize color pickers when a tab is shown,
     because pickers in hidden elements don't render.
  ══════════════════════════════════════════════════ */
  $(document).on('click', '.avdsr-tab', function () {
    var tab = $(this).data('tab');

    // Switch active tab button
    $('.avdsr-tab').removeClass('avdsr-tab--active');
    $(this).addClass('avdsr-tab--active');

    // Switch visible panel
    $('.avdsr-tab-panel').addClass('avdsr-tab-panel--hidden');
    $('#tab-' + tab).removeClass('avdsr-tab-panel--hidden');

    // Init any pickers inside the newly-visible panel
    initColorPickers('#tab-' + tab);
  });


  /* ══════════════════════════════════════════════════
     FONT PREVIEW — live font family swap + Google
     Fonts dynamic load when dropdown changes
  ══════════════════════════════════════════════════ */
  $(document).on('change', '.avdsr-font-select', function () {
    var font      = $(this).val();
    var previewId = $(this).data('preview');
    var $preview  = $('#' + previewId);

    if ( $preview.length ) {
      $preview.css('font-family', "'" + font + "', sans-serif");
    }

    // Dynamically load the chosen font so preview renders immediately
    var href = 'https://fonts.googleapis.com/css2?family='
             + encodeURIComponent(font)
             + ':wght@400;600;700;800&display=swap';
    if ( !$('link[href="' + href + '"]').length ) {
      $('<link rel="stylesheet">').attr('href', href).appendTo('head');
    }
  });


  /* ══════════════════════════════════════════════════
     COPY SHORTCODE
  ══════════════════════════════════════════════════ */
  window.avdsrCopyShortcode = function (el) {
    var text = el.textContent.trim();
    if (navigator.clipboard) {
      navigator.clipboard.writeText(text).then(function () { avdsrFlash(el); });
    } else {
      var ta = document.createElement('textarea');
      ta.value = text; document.body.appendChild(ta);
      ta.select(); document.execCommand('copy');
      document.body.removeChild(ta); avdsrFlash(el);
    }
  };

  function avdsrFlash(el) {
    var orig = el.textContent, origBg = el.style.background, origColor = el.style.color;
    el.textContent = '✓ Copied!';
    el.style.background = '#d4edda'; el.style.color = '#155724';
    setTimeout(function () {
      el.textContent = orig; el.style.background = origBg; el.style.color = origColor;
    }, 1800);
  }


  /* No media uploader — this plugin has no image upload fields. */


  /* ══════════════════════════════════════════════════
     AUTO-DISMISS NOTICES
  ══════════════════════════════════════════════════ */
  setTimeout(function () { $('.avdsr-notice').fadeOut(400); }, 4000);

});

/* ══════════════════════════════════════════════════
   AROUND THE AREA — LIVE PREVIEW
══════════════════════════════════════════════════ */
(function($) {
  // Color pickers that map to preview element inline styles
  var colorMap = {
    'around_bg_color':       function(v) {
      $('#avdsr-around-preview').css('background', v);
    },
    'around_text_color':     function(v) {
      $('#avdsr-around-prev-title').css('color', v);
    },
    'around_subtitle_color': function(v) {
      $('#avdsr-around-prev-sub').css('color', v);
    },
    'around_tab_color':      function(v) {
      $('#avdsr-around-prev-tab-1,#avdsr-around-prev-tab-2,#avdsr-around-prev-tab-3,#avdsr-around-prev-tab-4').css('color', v);
    },
    'around_tab_active_color': function(v) {
      $('#avdsr-around-prev-tab-0').css('color', v);
    },
    'around_tab_accent_color': function(v) {
      $('#avdsr-around-prev-tab-0').css('border-bottom-color', v);
    },
    'around_card_bg':        function(v) {
      $('#avdsr-around-prev-card-0,#avdsr-around-prev-card-1,#avdsr-around-prev-card-2,#avdsr-around-prev-card-3').css('background', v);
    },
    'around_card_name_color':function(v) {
      $('[id^="avdsr-around-prev-cname-"]').css('color', v);
    },
    'around_star_color':     function(v) {
      $('[id^="avdsr-around-prev-star-"]').css('color', v);
    },
    'around_nav_bg':         function(v) {
      $('#avdsr-around-prev-nav').css('background', v);
    },
    'around_nav_color':      function(v) {
      $('#avdsr-around-prev-nav').css('color', v);
    },
  };

  // Hook into existing wpColorPicker change events
  $.each(colorMap, function(field, updateFn) {
    $('[name="' + field + '"]').on('change', function() {
      updateFn($(this).val());
    });
  });

  // Font selector
  $(document).on('change', '#around-title-font', function() {
    var font = $(this).val();
    $('#around-font-preview').css('font-family', "'" + font + "', Georgia, serif");
    $('#avdsr-around-prev-title').css('font-family', "'" + font + "', Georgia, serif");
  });

})(jQuery);

/* ── AROUND: Heading text + size live preview ── */
(function() {
  // Heading text input → update both previews
  document.addEventListener('input', function(e) {
    if (e.target && e.target.id === 'around-title-text') {
      var val = e.target.value || 'Around The Area';
      var prev = document.getElementById('avdsr-around-prev-title');
      var fontPrev = document.getElementById('around-font-preview');
      if (prev)     prev.textContent     = val;
      if (fontPrev) fontPrev.textContent = val;
    }

    // Size slider → update label + both previews
    if (e.target && e.target.id === 'around-title-size') {
      var rem  = e.target.value;
      var lbl  = document.getElementById('around-title-size-val');
      var fontPrev = document.getElementById('around-font-preview');
      if (lbl)      lbl.textContent       = rem + 'rem';
      if (fontPrev) fontPrev.style.fontSize = rem + 'rem';
      // Keep top preview at a scaled-down size (max 2.4rem so it fits)
      var scaled = Math.min(parseFloat(rem) * 0.55, 2.4);
      var prev = document.getElementById('avdsr-around-prev-title');
      if (prev) prev.style.fontSize = scaled + 'rem';
    }
  });

  // Font dropdown → update font preview text
  document.addEventListener('change', function(e) {
    if (e.target && e.target.id === 'around-title-font') {
      var font = e.target.value;
      var fontPrev = document.getElementById('around-font-preview');
      var prev     = document.getElementById('avdsr-around-prev-title');
      var family   = "'" + font + "', Georgia, serif";
      if (fontPrev) fontPrev.style.fontFamily = family;
      if (prev)     prev.style.fontFamily     = family;
    }
  });
})();
