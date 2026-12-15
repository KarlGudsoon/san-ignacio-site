document.addEventListener("DOMContentLoaded", function () {
  const params = new URLSearchParams(window.location.search);

  cargarCursos();

  if (params.get("exito") === "1") {
    const modal = new bootstrap.Modal(document.getElementById("successModal"));
    modal.show();
    window.history.replaceState({}, document.title, window.location.pathname);
  }

  const modal = new bootstrap.Modal(document.getElementById("modalInicio"));
  modal.show();

  
});

const checkbox = document.getElementById("checkboxAdmision");

checkbox.addEventListener("change", function () {
  const boton = document.getElementById("botonAdmision");
  boton.disabled = !this.checked;
});

async function cargarCursos() {
  const select = document.getElementById("curso_preferido");
  if (!select) return;

  try {
    const response = await fetch("/luminary/api/public/cursos.php");
    const data = await response.json();

    if (!data.success || !Array.isArray(data.cursos)) return;

    select.innerHTML = '<option disabled selected value="">Seleccione una opción</option>';

    const jornadas = ["Mañana", "Tarde", "Noche"];
    jornadas.forEach((jornada) => {
      const cursosJornada = data.cursos.filter((c) => c.jornada === jornada);
      if (cursosJornada.length === 0) return;

      const group = document.createElement("optgroup");
      group.label = "Jornada " + jornada;

      cursosJornada.forEach((curso) => {
        const option = document.createElement("option");
        option.value = curso.id;

        const detalle = String(curso.nivel) === "1°" ? "1° y 2° Medio" : "3° y 4° Medio";
        let texto = curso.nivel + " Nivel " + curso.letra + " (" + detalle + ")";

        if (Number(curso.disponible) === 0) {
          option.disabled = true;
          texto += " (Sin cupos)";
        }

        option.textContent = texto;
        group.appendChild(option);
      });

      select.appendChild(group);
    });
  } catch (e) {
    console.error("Error al cargar cursos:", e);
  }
}
