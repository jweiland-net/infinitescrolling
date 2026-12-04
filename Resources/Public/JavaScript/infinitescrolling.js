(function ($) {
  $(function () {
    if (!window.InfiniteScrollingConfig) {
      return;
    }

    const config = window.InfiniteScrollingConfig;

    const scrollContainer = config.scrollContainer === 'window'
      ? $(window)
      : $(config.scrollContainer);

    const ias = $.ias({
      container: config.container,
      scrollContainer,
      item: config.item,
      pagination: config.pagination,
      next: config.next,
      delay: config.delay,
      negativeMargin: config.negativeMargin
    });

    // IAS extensions in the order defined by the PSR-14 event ModifyIasExtensionsEvent
    (config.extensions || []).forEach(({ identifier, class: className, options }) => {
      const ExtensionClass = window[className];

      if (typeof ExtensionClass !== 'function') {
        console.warn(`EXT:infinitescrolling: IAS extension "${identifier}" skipped, class "${className}" is not defined.`);
        return;
      }

      ias.extension(new ExtensionClass(options));
    });
  });
})(jQuery);
