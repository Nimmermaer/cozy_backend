import "bootstrap/scss/bootstrap.scss";
import "../Scss/main.scss";
import "bootstrap";
// Neu: Slider importieren
import { initSliders } from "./slider.js";

// Initialisierung beim Laden
document.addEventListener('DOMContentLoaded', () => {
  initSliders();
});
