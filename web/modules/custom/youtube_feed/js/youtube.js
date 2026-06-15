(function (Drupal, once) {

  Drupal.behaviors.youtubeFeed = {
    attach: function (context) {

      once('yt-open', '.youtube-thumb', context).forEach(function (el) {

        el.addEventListener('click', function (e) {
          e.preventDefault();

          const id = this.getAttribute('data-video');
          const modal = document.getElementById('yt-modal');
          const frame = document.getElementById('yt-frame');

          frame.src = "https://www.youtube.com/embed/" + id + "?autoplay=1";

          modal.classList.add('is-open');
          document.body.classList.add('modal-open');
        });

      });

      once('yt-close', '.yt-close', context).forEach(function (el) {

        el.addEventListener('click', function () {

          const modal = document.getElementById('yt-modal');
          const frame = document.getElementById('yt-frame');

          modal.classList.remove('is-open');
          document.body.classList.remove('modal-open');

          frame.src = "";
        });

      });

    }
  };

})(Drupal, once);