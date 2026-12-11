/* LittleShield — shared front-end behaviour (no backend code here).
   1) Loads reusable HTML from /components  2) small UI helpers.
   NOTE: fetch() needs a local server (XAMPP / VS Code Live Server), not file:// */
(async function () {
  const body = document.body,
    root = body.dataset.root || "";

  // 1) Load components: <div data-include="navbar"></div> -> components/navbar.php
  const slots = [...document.querySelectorAll("[data-include]")];
  await Promise.all(
    slots.map(async (el) => {
      try {
        const html = await (
          await fetch(`${root}components/${el.dataset.include}.php`)
        ).text();
        el.outerHTML = html.replaceAll("{{root}}", root);
      } catch (e) {
        console.error("Component failed:", el.dataset.include, e);
      }
    }),
  );

  // Mark active link, fill title / user name
  
  // Mark active link and fill page title
  const page = body.dataset.page;

  document.querySelectorAll('[data-nav]').forEach(a =>
    a.classList.toggle('active', a.dataset.nav === page)
  );

  document.querySelectorAll('.js-title').forEach(e =>
    e.textContent = body.dataset.title || ''
  );

  // Get the actual logged-in user's name from PHP session

  // Get the actual logged-in user's name from PHP session
  try {
    const response = await fetch(`${root}get_user.php`);

    if (!response.ok) {
      throw new Error("Could not fetch user information");
    }

    // Convert the JSON response into a JavaScript object
    const user = await response.json();

    console.log("User data:", user);

    // Get the user's name
    const userName = user.user_name || "Guest";

    // Display the user's name
    document.querySelectorAll(".js-user").forEach(e => {
      e.textContent = userName;
    });

    // Display the first letter in the avatar
    document.querySelectorAll(".js-av").forEach(e => {
      e.textContent = userName.charAt(0).toUpperCase();
    });

  } catch (error) {
    console.error("Could not load user information:", error);
  }


  // Current year
  document.querySelectorAll('.js-year').forEach(e =>
    e.textContent = new Date().getFullYear()
  );

  // Sidebar toggle
  const side = document.querySelector('.dash-side');

  document.querySelectorAll('.side-toggle').forEach(b =>
    b.onclick = () => side?.classList.toggle('open')
  );


  const toast = (msg) => {
    const t = document.createElement("div");
    t.className = "ls-toast";
    t.textContent = msg;
    document.body.append(t);
    setTimeout(() => t.remove(), 2600);
  };

  // 2) Forms: Bootstrap validation. data-demo forms show a toast (remove attribute when wiring backend)
  document.querySelectorAll("form.needs-validation").forEach((f) =>
    f.addEventListener("submit", (e) => {
      if (!f.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      } else if (f.dataset.demo !== undefined) {
        e.preventDefault();
        toast(f.dataset.demo || "Saved");
        if (f.dataset.go)
          setTimeout(() => (location.href = root + f.dataset.go), 900);
      }
      f.classList.add("was-validated");
    }),
  );

  // Login/Sign-up role tabs: <button data-role="parent">; sets hidden input + redirect target
  document.querySelectorAll(".role-tabs button").forEach((b) =>
    b.addEventListener("click", () => {
      b.parentElement
        .querySelectorAll("button")
        .forEach((x) => x.classList.toggle("active", x === b));
      const f = b.closest("form");
      f.querySelector("[name=role]").value = b.dataset.role;
      if (b.dataset.go) f.dataset.go = b.dataset.go;
      f.querySelectorAll("[data-for]").forEach((s) => {
        s.hidden = s.dataset.for !== b.dataset.role;
        s.querySelectorAll("input,select,textarea").forEach(
          (i) => (i.disabled = s.hidden),
        );
      });
    }),
  );
  document
    .querySelectorAll(".role-tabs button.active")
    .forEach((b) => b.click()); // set initial state

  // Table search + status filter: <input data-filter="#tbl"> and <select data-filter-col="#tbl">
  document.querySelectorAll("[data-filter]").forEach((i) =>
    i.addEventListener("input", () => {
      const q = i.value.toLowerCase();
      document
        .querySelectorAll(i.dataset.filter + " tbody tr")
        .forEach((r) => (r.hidden = !r.textContent.toLowerCase().includes(q)));
    }),
  );
  document.querySelectorAll("[data-filter-status]").forEach((s) =>
    s.addEventListener("change", () => {
      document
        .querySelectorAll(s.dataset.filterStatus + " tbody tr")
        .forEach(
          (r) =>
            (r.hidden =
              s.value &&
              !r
                .querySelector(".st")
                ?.textContent.toLowerCase()
                .includes(s.value)),
        );
    }),
  );

  // Row actions (demo): approve / reject / vaccinated / delete
  const setSt = (row, cls, txt) => {
    const s = row.querySelector(".st");
    s.className = "st " + cls;
    s.textContent = txt;
    row.querySelectorAll("[data-act]").forEach((b) => b.remove());
  };
  let pendingDelete = null;
  document.addEventListener("click", (e) => {
    const b = e.target.closest("[data-act]");
    if (!b) return;
    const row = b.closest("tr");
    if (b.dataset.act === "approve") {
      setSt(row, "st-approved", "Approved");
      toast("Request approved");
    }
    if (b.dataset.act === "reject") {
      setSt(row, "st-rejected", "Rejected");
      toast("Request rejected");
    }
    if (b.dataset.act === "vaccinated") {
      setSt(row, "st-done", "Vaccinated");
      toast("Marked as vaccinated");
    }
    if (b.dataset.act === "notvaccinated") {
      setSt(row, "st-missed", "Not vaccinated");
      toast("Marked as not vaccinated");
    }
    if (b.dataset.act === "delete") {
      pendingDelete = row;
      bootstrap.Modal.getOrCreateInstance(
        document.getElementById("confirmModal"),
      ).show();
    }
    if (b.dataset.act === "toggle") {
      const on = row.querySelector(".st").textContent === "Available";
      setSt(
        row,
        on ? "st-unavailable" : "st-available",
        on ? "Unavailable" : "Available",
      );
      toast("Availability updated");
    }
  });
  document.addEventListener("click", (e) => {
    if (e.target.id === "confirmYes" && pendingDelete) {
      pendingDelete.remove();
      pendingDelete = null;
      bootstrap.Modal.getInstance(
        document.getElementById("confirmModal"),
      ).hide();
      toast("Deleted");
    }
  });

  // Hospital search preview (public pages)
  const hs = document.getElementById("hospitalSearch");
  if (hs) {
    const run = () => {
      const q = hs.querySelector("input").value.toLowerCase(),
        a = hs.querySelector("select").value.toLowerCase();
      let n = 0;
      document.querySelectorAll(".hospital-card").forEach((c) => {
        const t = c.textContent.toLowerCase(),
          ok = t.includes(q) && (!a || t.includes(a));
        c.parentElement.hidden = !ok;
        n += ok;
      });
      document.getElementById("noHospitals").hidden = n > 0;
    };
    hs.addEventListener("submit", (e) => {
      e.preventDefault();
      run();
    });
    hs.addEventListener("input", run);
  }
})();
