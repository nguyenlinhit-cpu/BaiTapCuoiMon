import { qrcode } from "./qrcode-generator.mjs";

const anhQr = document.querySelector("[data-ma-qr-thanh-toan]");
const maQr = qrcode(0, anhQr.dataset.suaLoi ?? "M");
maQr.addData(anhQr.dataset.maQrThanhToan);
maQr.make();

const soO = maQr.getModuleCount() + 8;
const kichThuocO = Math.max(2, Math.floor(280 / soO));
anhQr.width = soO * kichThuocO;
anhQr.height = anhQr.width;
anhQr.src = maQr.createDataURL(kichThuocO, 4 * kichThuocO);
document.getElementById("khoi-qr-thanh-toan").hidden = false;
