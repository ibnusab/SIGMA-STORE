/**
 * Global App JS - Sigma Store
 * Vanilla JS + jQuery + SweetAlert2 integration
 */

// Define global helpers immediately so they are available as soon as this script is loaded
window.formatRupiah = function(number) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0
  }).format(number);
};

window.showToast = function(message, icon = 'info') {
  if (typeof Swal !== 'undefined') {
    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    });

    Toast.fire({
      icon: icon,
      title: message
    });
  } else {
    console.log("Toast:", message);
  }
};

$(document).ready(function() {
  // 1. Dark Mode Toggle setup
  const initDarkMode = () => {
    const isDark = localStorage.getItem("dark_mode") === "true";
    if (isDark) {
      $("body").addClass("dark-mode");
      $("#darkModeIcon").removeClass("fa-moon").addClass("fa-sun");
    } else {
      $("body").removeClass("dark-mode");
      $("#darkModeIcon").removeClass("fa-sun").addClass("fa-moon");
    }
  };

  initDarkMode();

  $(document).on("click", "#btnToggleDarkMode", function(e) {
    e.preventDefault();
    const isDarkNow = $("body").hasClass("dark-mode");
    if (isDarkNow) {
      $("body").removeClass("dark-mode");
      localStorage.setItem("dark_mode", "false");
      $("#darkModeIcon").removeClass("fa-sun").addClass("fa-moon");
    } else {
      $("body").addClass("dark-mode");
      localStorage.setItem("dark_mode", "true");
      $("#darkModeIcon").removeClass("fa-moon").addClass("fa-sun");
    }
  });

  // 2. Fetch current session to display cart count and manage auth state
  window.loadCartCount = function() {
    $.get("/api/cart.php", function(response) {
      if (response && response.status === "success") {
        const count = response.items.reduce((acc, item) => acc + item.qty, 0);
        $("#cartBadgeCount").text(count);
        if (count > 0) {
          $("#cartBadgeCount").show();
        } else {
          $("#cartBadgeCount").hide();
        }
      }
    });
  };

  window.loadCartCount();

  // 3. Responsive Sidebar Toggle Handler (Desktop Collapse & Mobile Offcanvas)
  const isDesktop = () => window.matchMedia("(min-width: 992px)").matches;

  const initSidebarState = () => {
    const isCollapsed = localStorage.getItem("sidebar_collapsed") === "true";
    if (isCollapsed && isDesktop()) {
      $("#adminSidebar").addClass("collapsed");
    }
  };

  initSidebarState();

  $(document).on("click", "#btnToggleSidebar", function(e) {
    e.preventDefault();
    
    if (isDesktop()) {
      // Desktop: collapse / expand sidebar (no backdrop)
      $("#sidebarBackdrop").removeClass("show-sidebar");
      $("#adminSidebar").removeClass("show-sidebar").toggleClass("collapsed");
      const isNowCollapsed = $("#adminSidebar").hasClass("collapsed");
      localStorage.setItem("sidebar_collapsed", isNowCollapsed ? "true" : "false");
    } else {
      // Mobile / Tablet: slide in / out offcanvas with overlay backdrop
      $("#adminSidebar").removeClass("collapsed").toggleClass("show-sidebar");
      $("#sidebarBackdrop").toggleClass("show-sidebar");
    }
  });

  // Close mobile sidebar on backdrop click or close button click
  $(document).on("click", "#sidebarBackdrop, #btnCloseSidebarMobile", function(e) {
    e.preventDefault();
    $("#adminSidebar").removeClass("show-sidebar");
    $("#sidebarBackdrop").removeClass("show-sidebar");
  });

  // 4. Quick Add To Cart Handler
  $(document).on("click", ".btn-add-to-cart", function(e) {
    e.preventDefault();
    const prodId = $(this).data("product-id");
    const qty = $(this).data("qty") || 1;

    $.ajax({
      url: "/api/cart.php",
      method: "POST",
      data: {
        action: "add",
        produk_id: prodId,
        qty: qty
      },
      success: function(response) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: response.message,
            showConfirmButton: false,
            timer: 1500
          });
        } else {
          alert(response.message);
        }
        window.loadCartCount();
      },
      error: function(xhr) {
        const err = xhr.responseJSON;
        const errMsg = err ? err.message : 'Gagal menambahkan produk ke keranjang.';
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: errMsg
          });
        } else {
          alert(errMsg);
        }
      }
    });
  });
});
