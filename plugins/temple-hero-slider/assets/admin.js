/* Admin screen: add, remove, reorder slides and pick images from the Media Library. */
jQuery(function ($) {
  var $wrap = $('.thsl-admin');
  if (!$wrap.length) { return; }
  var $list = $wrap.find('.thsl-slides');

  function renumber() {
    $list.children('.thsl-slide').each(function (n) {
      $(this).find('.thsl-slide-label').text('Slide ' + (n + 1));
    });
  }

  function setPreview($slide, url) {
    var $p = $slide.find('.thsl-preview').empty();
    if (url) { $('<img alt="">').attr('src', url).appendTo($p); }
  }

  $wrap.on('click', '.thsl-add', function () {
    var key = 'n' + Date.now();
    var html = $wrap.find('.thsl-template').html().split('__i__').join(key);
    $list.append(html);
    renumber();
    $list.children('.thsl-slide').last().find('.thsl-title').trigger('focus');
  });

  $wrap.on('click', '.thsl-remove', function () {
    if (window.confirm('Remove this slide? It is deleted when you click "Save slides".')) {
      $(this).closest('.thsl-slide').remove();
      renumber();
    }
  });

  $wrap.on('click', '.thsl-up', function () {
    var $s = $(this).closest('.thsl-slide');
    $s.prev('.thsl-slide').before($s);
    renumber();
  });

  $wrap.on('click', '.thsl-down', function () {
    var $s = $(this).closest('.thsl-slide');
    $s.next('.thsl-slide').after($s);
    renumber();
  });

  $wrap.on('input', '.thsl-title', function () {
    $(this).closest('.thsl-slide').find('.thsl-slide-name').text($(this).val());
  });

  $wrap.on('change', '.thsl-image', function () {
    setPreview($(this).closest('.thsl-slide'), $(this).val());
  });

  $wrap.on('click', '.thsl-pick', function (e) {
    e.preventDefault();
    var $slide = $(this).closest('.thsl-slide');
    var frame = wp.media({ title: 'Choose slide image', button: { text: 'Use this image' }, library: { type: 'image' }, multiple: false });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      var url = (a.sizes && a.sizes.large) ? a.sizes.large.url : a.url;
      if (a.sizes && a.sizes.full && a.width && a.width <= 2000) { url = a.sizes.full.url; }
      $slide.find('.thsl-image').val(url);
      if (!$slide.find('.thsl-alt').val() && a.alt) { $slide.find('.thsl-alt').val(a.alt); }
      setPreview($slide, url);
    });
    frame.open();
  });

  $wrap.on('click', '.thsl-copy', function () {
    var $b = $(this), text = $b.data('copy');
    function done() { $b.text('Copied'); setTimeout(function () { $b.text('Copy'); }, 1500); }
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text).then(done); }
    else { var $t = $('<textarea>').val(text).appendTo('body').select(); document.execCommand('copy'); $t.remove(); done(); }
  });

  if ($.fn.sortable) {
    $list.sortable({ handle: '.thsl-handle', items: '> .thsl-slide', update: renumber });
  }
  renumber();
});
