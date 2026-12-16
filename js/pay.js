// Entry fee by UPI: a link that opens the phone's UPI app, a QR code for computers, then the UTR form.
(() => {
  const { $, api } = window.SPECTS;
  const ref = new URLSearchParams(location.search).get("ref") || localStorage.getItem("upl_ref") || "";
  if (ref) $("#ref").value = ref.toUpperCase();
  api("pay").then((p) => {
    if (!p.fee || !p.upi_id) { $("#nofee").hidden = false; return; }
    const note = `UPL entry ${$("#ref").value || ""}`.trim();
    const upi = `upi://pay?pa=${encodeURIComponent(p.upi_id)}&pn=${encodeURIComponent(p.upi_name || "SPECTS")}&am=${p.fee}&cu=INR&tn=${encodeURIComponent(note)}`;
    $("#amt").textContent = `₹${p.fee.toLocaleString("en-IN")}`;
    $("#upi-btn").href = upi;
    $("#upi-id").textContent = p.upi_id;
    const q = qrcode(0, "M");
    q.addData(upi);
    q.make();
    const c = $("#upi-qr"), x = c.getContext("2d"), n = q.getModuleCount(), s = Math.floor(600 / (n + 8)), o = Math.floor((600 - s * n) / 2);
    x.fillStyle = "#fff"; x.fillRect(0, 0, 600, 600); x.fillStyle = "#08122b";
    for (let r = 0; r < n; r++) for (let k = 0; k < n; k++) if (q.isDark(r, k)) x.fillRect(o + k * s, o + r * s, s, s);
    $("#payblock").hidden = false;
  }).catch(() => { $("#nofee").hidden = false; });
})();
