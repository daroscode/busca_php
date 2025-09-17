const trigger = document.querySelector("#resultTable");
const target = document.querySelector("#btnSearch");

if (trigger) {
  target.value = "Limpar"; // show
  target.classList.remove("btn-primary");
  target.classList.add("btn-warning");
} else {
  target.value = "Buscar"; // hide
  target.classList.remove("btn-warning");
  target.classList.add("btn-primary");
}
