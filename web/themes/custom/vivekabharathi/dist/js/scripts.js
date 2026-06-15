(function (Drupal, once) {

  Drupal.behaviors.smoothScroll = {
    attach: function (context) {

      once('smoothScroll', 'a[href^="#"]', context).forEach(function (anchor) {

        anchor.addEventListener('click', function (e) {
          const targetId = this.getAttribute('href');

          if (targetId.length > 1) {
            const target = document.querySelector(targetId);

            if (target) {
              e.preventDefault();

              const offset = 80; // adjust for Bootstrap fixed navbar
              const top = target.getBoundingClientRect().top + window.pageYOffset - offset;

              window.scrollTo({
                top: top,
                behavior: 'smooth'
              });
            }
          }
        });

      });

    }
  };

})(Drupal, once);