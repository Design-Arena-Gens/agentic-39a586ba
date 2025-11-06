(function ($) {
  $(function () {
    const $buttons = $('[data-gii-oauth="google"]');
    if (!$buttons.length || typeof giiSaaSAuth === "undefined") {
      return;
    }

    const fetchUrl = async () => {
      try {
        const response = await fetch(giiSaaSAuth.oauthUrl, {
          headers: {
            "X-WP-Nonce": giiSaaSAuth.nonce,
          },
        });
        if (!response.ok) throw new Error("OAuth endpoint failed");
        const data = await response.json();
        return data.url || "#";
      } catch (err) {
        return "#";
      }
    };

    $buttons.on("click", async function (event) {
      const $self = $(this);
      const href = $self.attr("href");
      if (href && href !== "#") {
        return;
      }
      event.preventDefault();
      $self.addClass("is-loading");
      const url = await fetchUrl();
      window.location.href = url;
    });
  });
})(jQuery);
