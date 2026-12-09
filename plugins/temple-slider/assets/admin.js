/* Admin screen: add, remove, reorder slides and pick images from the Media Library. */
jQuery(function ($) {
  var $wrap = $('.tsl-admin');
  if (!$wrap.length) { return; }
  var $list = $wrap.find('.tsl-slides');

  function renumber() {
    $list.children('.tsl-slide').each(function (n) {
      $(this).find('.tsl-slide-label').text('Slide ' + (n + 1));
    });
  }

  function setPreview($slide, url) {
    var $p = $slide.find('.tsl-preview').empty();
    if (url) { $('<img alt="">').attr('src', url).appendTo($p); }
  }

  $wrap.on('click', '.tsl-add', function () {
    var key = 'n' + Date.now();
    var html = $wrap.find('.tsl-template').html().split('__i__').join(key);
    $list.append(html);
    renumber();
    $list.children('.tsl-slide').last().find('.tsl-title').trigger('focus');
  });

  $wrap.on('click', '.tsl-remove', function () {
    if (window.confirm('Remove this slide? It is deleted when you click "Save slides".')) {
      $(this).closest('.tsl-slide').remove();
      renumber();
    }
  });

  $wrap.on('click', '.tsl-up', function () {
    var $s = $(this).closest('.tsl-slide');
    $s.prev('.tsl-slide').before($s);
    renumber();
  });

  $wrap.on('click', '.tsl-down', function () {
    var $s = $(this).closest('.tsl-slide');
    $s.next('.tsl-slide').after($s);
    renumber();
  });

  $wrap.on('input', '.tsl-title', function () {
    $(this).closest('.tsl-slide').find('.tsl-slide-name').text($(this).val());
  });

  $wrap.on('change', '.tsl-image', function () {
    setPreview($(this).closest('.tsl-slide'), $(this).val());
  });

  $wrap.on('click', '.tsl-pick', function (e) {
    e.preventDefault();
    var $slide = $(this).closest('.tsl-slide');
    var frame = wp.media({ title: 'Choose slide image', button: { text: 'Use this image' }, library: { type: 'image' }, multiple: false });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      var url = (a.sizes && a.sizes.large) ? a.sizes.large.url : a.url;
      if (a.sizes && a.sizes.full && a.width && a.width <= 2000) { url = a.sizes.full.url; }
      $slide.find('.tsl-image').val(url);
      if (!$slide.find('.tsl-alt').val() && a.alt) { $slide.find('.tsl-alt').val(a.alt); }
      setPreview($slide, url);
    });
    frame.open();
  });

  $wrap.on('click', '.tsl-copy', function () {
    var $b = $(this), text = $b.data('copy');
    function done() { $b.text('Copied'); setTimeout(function () { $b.text('Copy'); }, 1500); }
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text).then(done); }
    else { var $t = $('<textarea>').val(text).appendTo('body').select(); document.execCommand('copy'); $t.remove(); done(); }
  });

  if ($.fn.sortable) {
    $list.sortable({ handle: '.tsl-handle', items: '> .tsl-slide', update: renumber });
  }
  renumber();
});
