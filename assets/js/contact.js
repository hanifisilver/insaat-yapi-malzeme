/**
 * İletişim formu — jQuery bağımsız gönderim
 */
(function () {
  function ready(fn) {
    if (document.readyState !== "loading") {
      fn();
    } else {
      document.addEventListener("DOMContentLoaded", fn);
    }
  }

  function showAlert(type, text) {
    var form = document.getElementById("contactForm");
    if (!form) return;
    var box = document.getElementById("contactFormAlert");
    if (!box) {
      box = document.createElement("div");
      box.id = "contactFormAlert";
      box.className = "contact-form-alert";
      box.setAttribute("role", "alert");
      form.insertBefore(box, form.firstChild);
    }
    box.className = "contact-form-alert " + (type === "success" ? "is-success" : "is-error");
    box.textContent = text;
    box.style.display = "block";
    box.scrollIntoView({ behavior: "smooth", block: "center" });
  }

  function val(id) {
    var el = document.getElementById(id);
    return el ? String(el.value || "").trim() : "";
  }

  function validate() {
    var name = val("name");
    var email = val("email");
    var phone = val("phone");
    var subject = val("subject");
    var message = val("message");

    if (name.length < 2) return "Lütfen adınızı girin.";
    if (!email || email.indexOf("@") < 1) return "Geçerli bir e-posta girin.";
    var digits = phone.replace(/\D+/g, "");
    if (digits.length < 10) return "Geçerli bir telefon numarası girin.";
    if (subject.length < 2) return "Lütfen bir konu girin.";
    if (message.length < 10) return "Mesajınız çok kısa.";
    return "";
  }

  function submitForm(form) {
    var btn = form.querySelector('button[type="submit"]');
    var original = btn ? btn.textContent : "Gönder";
    var err = validate();
    if (err) {
      showAlert("error", err);
      return;
    }

    if (btn) {
      btn.disabled = true;
      btn.textContent = "Gönderiliyor...";
    }

    var alertBox = document.getElementById("contactFormAlert");
    if (alertBox) alertBox.style.display = "none";

    var action = form.getAttribute("action") || "contact_process.php";
    var body = new FormData(form);

    fetch(action, {
      method: "POST",
      body: body,
      credentials: "same-origin",
      headers: { Accept: "application/json" }
    })
      .then(function (res) {
        return res.text().then(function (text) {
          var data = null;
          try {
            data = JSON.parse(text);
          } catch (e) {
            data = null;
          }
          return { ok: res.ok, status: res.status, data: data, raw: text };
        });
      })
      .then(function (result) {
        if (result.data && result.data.success) {
          showAlert("success", "Mesajınız başarıyla gönderildi. En kısa sürede dönüş yapacağız.");
          form.reset();
          return;
        }
        var msg =
          (result.data && result.data.error) ||
          "Mesaj gönderilemedi. Lütfen tekrar deneyin.";
        showAlert("error", msg);
      })
      .catch(function () {
        showAlert("error", "Bağlantı hatası. Lütfen tekrar deneyin.");
      })
      .then(function () {
        if (btn) {
          btn.disabled = false;
          btn.textContent = original;
        }
      });
  }

  ready(function () {
    var form = document.getElementById("contactForm");
    if (!form) return;

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      e.stopPropagation();
      submitForm(form);
    });
  });
})();
