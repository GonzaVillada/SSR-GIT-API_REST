document.getElementById("formTarea").addEventListener("submit", async (e) => {
  e.preventDefault();

  const title = document.getElementById("nuevaTarea").value.trim();
  if (!title) return;

  try {
    await fetch("http://localhost:8000/tareas", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ title })
    });

    // Limpiar input
    document.getElementById("nuevaTarea").value = "";

    // Recargar la página para ver la nueva tarea (SSR)
    location.reload();
  } catch (error) {
    console.error("Error al agregar la tarea:", error);
    alert("No se pudo agregar la tarea");
  }
});
