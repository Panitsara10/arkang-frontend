           <!-- Favicon and Touch Icons-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url('template')}}/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('template')}}/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ url('template')}}/favicon-16x16.png">
    <link rel="manifest" href="{{ url('template')}}/site.webmanifest">
    <link rel="mask-icon" color="#fe6a6a" href="{{ url('template')}}/safari-pinned-tab.svg">
       
       <!-- Vendor Styles including: Font Icons, Plugins, etc.-->
        <link rel="stylesheet" media="screen" href="{{ url('template/vendor')}}/simplebar/dist/simplebar.min.css"/>
        <link rel="stylesheet" media="screen" href="{{ url('template/vendor')}}/tiny-slider/dist/tiny-slider.css"/>
        <link rel="stylesheet" media="screen" href="{{ url('template/vendor')}}/prismjs/themes/prism.css"/>
        <link rel="stylesheet" media="screen" href="{{ url('template/vendor')}}/prismjs/plugins/toolbar/prism-toolbar.css"/>
        <link rel="stylesheet" media="screen" href="{{ url('template/vendor')}}/prismjs/plugins/line-numbers/prism-line-numbers.css"/>
        <!-- Main Theme Styles + Bootstrap-->
        <link rel="stylesheet" media="screen" href="{{ url('template')}}/css/theme.min.css">

              <!-- Vendor scrits: js libraries and plugins-->
      <script src="{{ url('template')}}/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
      <script src="{{ url('template')}}/vendor/simplebar/dist/simplebar.min.js"></script>
      <script src="{{ url('template')}}/vendor/tiny-slider/dist/min/tiny-slider.js"></script>
      <script src="{{ url('template')}}/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/components/prism-core.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/components/prism-markup.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/components/prism-clike.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/components/prism-javascript.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/components/prism-pug.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/plugins/toolbar/prism-toolbar.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/plugins/copy-to-clipboard/prism-copy-to-clipboard.min.js"></script>
      <script src="{{ url('template')}}/vendor/prismjs/plugins/line-numbers/prism-line-numbers.min.js"></script>
      <!-- Main theme script-->
      <script src="{{ url('template')}}/js/theme.min.js"></script>

<!-- Success toast -->
<!-- Basic toast example (remove fade show to hide toast initially) -->
<div class="toast fade show pb-1 mb-3" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="toast-header bg-success text-white">
    <i class="ci-check-circle me-2"></i>
    <span class="fw-medium me-auto">Complated update</span>
    <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
  </div>
  <div class="toast-body text-success">Hello, {{ $users->name }} ! Ready to serve you.</div>
</div>
