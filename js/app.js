$(document).ready(function () {
  const API_LIBROS = "api/libros.php";
  const API_AUTH = "api/auth.php";

  let librosCache = [];
  let categoriasCache = [];
  let timerBusqueda = null;
  let sesionActiva = false;
  let vistaActual = "grid";

  const modalLogin = new bootstrap.Modal(document.getElementById("modalLogin"));
  const modalLibro = new bootstrap.Modal(document.getElementById("modalLibro"));
  const modalDetalle = new bootstrap.Modal(document.getElementById("modalDetalle"));

  function escaparHtml(texto) {
    return $("<div>").text(texto ?? "").html();
  }

  function mostrarAlerta(mensaje, tipo = "success") {
    const alerta = $("#alertaGlobal");
    alerta
      .removeClass("d-none alert-success alert-danger alert-warning alert-info")
      .addClass(`alert-${tipo}`);
    $("#alertaTexto").text(mensaje);
  }

  $("#btnCerrarAlerta").on("click", function () {
    $("#alertaGlobal").addClass("d-none");
  });

  function verificarSesion() {
    $.getJSON(`${API_AUTH}?action=status`, function (res) {
      if (!res.ok) return;
      sesionActiva = res.autenticado;
      vistaActual = res.vistaPreferida || "grid";

      if (res.ultimoUsuario) {
        $("#loginUsuario").val(res.ultimoUsuario);
      }

      if (sesionActiva) {
        $("#badgeUsuario").removeClass("d-none");
        $("#nombreUsuarioActivo").text(`${res.nombre} (${res.rol})`);
        $("#btnAbrirLogin").addClass("d-none");
        $("#btnCerrarSesion").removeClass("d-none");
        $("#avisoSesion").html('<span class="text-success fw-semibold">✔ Sesión activa: permisos de edición habilitados</span>');
      } else {
        $("#badgeUsuario").addClass("d-none");
        $("#btnAbrirLogin").removeClass("d-none");
        $("#btnCerrarSesion").addClass("d-none");
        $("#avisoSesion").html('Inicia sesión (<code>admin</code> / <code>password</code>) para crear, editar o eliminar.');
      }

      renderizarCatalogo(librosCache);
    });
  }

  function cargarLibros() {
    const params = {
      q: $("#busqueda").val().trim(),
      categoria_id: $("#filtroCategoria").val(),
      disponible: $("#filtroDisponible").val(),
      orden: $("#ordenar").val(),
    };

    $.ajax({
      url: API_LIBROS,
      method: "GET",
      data: params,
      dataType: "json",
      success: function (res) {
        if (!res.ok) return;
        librosCache = res.data;
        categoriasCache = res.categorias;

        if (res.stats) {
          $("#statTotal").text(res.stats.total);
          $("#statDisponibles").text(res.stats.disponibles);
          $("#statPrestados").text(res.stats.prestados);
        }

        poblarCategorias(res.categorias);
        renderizarCatalogo(res.data);
        $("#contadorResultados").text(`Mostrando ${res.total} libro(s)`);
      },
      error: function () {
        $("#contadorResultados").text("Error al consultar el catálogo.");
      },
    });
  }

  function poblarCategorias(categorias) {
    const filtroSelect = $("#filtroCategoria");
    const formSelect = $("#libroCategoria");
    const selFiltro = filtroSelect.val();
    const selForm = formSelect.val();

    filtroSelect.find("option:not(:first)").remove();
    formSelect.empty();

    categorias.forEach((cat) => {
      filtroSelect.append(`<option value="${cat.id}">${escaparHtml(cat.nombre)}</option>`);
      formSelect.append(`<option value="${cat.id}">${escaparHtml(cat.nombre)}</option>`);
    });

    if (selFiltro) filtroSelect.val(selFiltro);
    if (selForm) formSelect.val(selForm);
  }

  function renderizarCatalogo(libros) {
    const grid = $("#catalogoGrid");
    grid.empty();

    if (!libros || libros.length === 0) {
      grid.html(`
        <div class="col-12">
          <div class="alert alert-secondary text-center py-4">
            No se encontraron libros con los filtros aplicados.
          </div>
        </div>
      `);
      return;
    }

    const colClass = vistaActual === "lista" ? "col-12" : "col-12 col-md-6 col-lg-4";

    libros.forEach((libro) => {
      const disponible = Number(libro.disponible) === 1;
      const badgeClass = disponible ? "bg-success-subtle text-success" : "bg-danger-subtle text-danger";
      const badgeText = disponible ? "Disponible en sala" : "Prestado";
      const toggleText = disponible ? "Prestar" : "Devolver";

      const botonesEdicion = sesionActiva
        ? `
          <button class="btn btn-outline-primary btn-sm btn-toggle" data-id="${libro.id}">${toggleText}</button>
          <button class="btn btn-outline-warning btn-sm btn-editar" data-id="${libro.id}">Editar</button>
          <button class="btn btn-outline-danger btn-sm btn-eliminar" data-id="${libro.id}">Eliminar</button>
        `
        : "";

      const card = `
        <div class="${colClass}">
          <article class="card book-card h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                  <span class="book-cat">${escaparHtml(libro.categoria_nombre)}</span>
                  <span class="badge rounded-pill ${badgeClass}">${badgeText}</span>
                </div>
                <h5 class="card-title fw-bold text-dark mb-1">${escaparHtml(libro.titulo)}</h5>
                <p class="card-subtitle text-muted small mb-2">${escaparHtml(libro.autor)} (${escaparHtml(libro.anio_publicacion)})</p>
                <p class="small text-secondary mb-3">
                  <strong>Editorial:</strong> ${escaparHtml(libro.editorial)} · <strong>ISBN:</strong> ${escaparHtml(libro.isbn)}
                </p>
              </div>
              <div class="d-flex flex-wrap gap-1 pt-2 border-top">
                <button class="btn btn-secondary btn-sm btn-detalle" data-id="${libro.id}">Sinopsis</button>
                ${botonesEdicion}
              </div>
            </div>
          </article>
        </div>
      `;
      grid.append(card);
    });
  }

  $("#busqueda").on("keyup", function () {
    clearTimeout(timerBusqueda);
    timerBusqueda = setTimeout(cargarLibros, 300);
  });

  $("#filtroCategoria, #filtroDisponible, #ordenar").on("change", cargarLibros);

  $("#btnCambiarVista").on("click", function () {
    const nuevaVista = vistaActual === "grid" ? "lista" : "grid";
    $.ajax({
      url: `${API_AUTH}?action=preferencia`,
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify({ vista: nuevaVista }),
      success: function (res) {
        if (res.ok) {
          vistaActual = res.vista;
          renderizarCatalogo(librosCache);
          mostrarAlerta(`Preferencia de vista (${vistaActual.toUpperCase()}) guardada en Cookie.`, "info");
        }
      },
    });
  });

  $("#btnExportar").on("click", function () {
    const params = $.param({
      q: $("#busqueda").val().trim(),
      categoria_id: $("#filtroCategoria").val(),
      disponible: $("#filtroDisponible").val(),
      orden: $("#ordenar").val(),
      formato: "csv",
    });
    window.location.href = `${API_LIBROS}?${params}`;
  });

  $("#btnAbrirLogin").on("click", () => modalLogin.show());

  $("#formLogin").on("submit", function (e) {
    e.preventDefault();
    const datos = {
      usuario: $("#loginUsuario").val().trim(),
      password: $("#loginPassword").val(),
      recordar: $("#loginRecordar").is(":checked"),
    };

    $.ajax({
      url: `${API_AUTH}?action=login`,
      method: "POST",
      contentType: "application/json",
      data: JSON.stringify(datos),
      success: function (res) {
        modalLogin.hide();
        $("#loginPassword").val("");
        mostrarAlerta(`Bienvenido, ${res.nombre}.`, "success");
        verificarSesion();
      },
      error: function (xhr) {
        const msg = xhr.responseJSON?.error || "Error al iniciar sesión.";
        mostrarAlerta(msg, "danger");
      },
    });
  });

  $("#btnCerrarSesion").on("click", function () {
    $.post(`${API_AUTH}?action=logout`, function () {
      mostrarAlerta("Sesión cerrada correctamente.", "info");
      verificarSesion();
    });
  });

  $("#btnAbrirModalCrear").on("click", function () {
    if (!sesionActiva) {
      mostrarAlerta("Debes iniciar sesión para registrar un libro.", "warning");
      modalLogin.show();
      return;
    }
    $("#formLibro")[0].reset();
    $("#libroId").val("");
    $("#modalLibroTitulo").text("Registrar Nuevo Libro");
    $("#btnGuardarLibro").text("Guardar Libro");
    $("#grupoDisponibleEditar").hide();
    modalLibro.show();
  });

  $(document).on("click", ".btn-editar", function () {
    const id = Number($(this).data("id"));
    const libro = librosCache.find((l) => Number(l.id) === id);
    if (!libro) return;

    $("#libroId").val(libro.id);
    $("#libroTitulo").val(libro.titulo);
    $("#libroAutor").val(libro.autor);
    $("#libroCategoria").val(libro.categoria_id);
    $("#libroAnio").val(libro.anio_publicacion);
    $("#libroIsbn").val(libro.isbn);
    $("#libroEditorial").val(libro.editorial);
    $("#libroPaginas").val(libro.paginas);
    $("#libroDisponible").val(libro.disponible);
    $("#libroSinopsis").val(libro.sinopsis);

    $("#modalLibroTitulo").text("Editar Libro");
    $("#btnGuardarLibro").text("Actualizar Cambios");
    $("#grupoDisponibleEditar").show();
    modalLibro.show();
  });

  $("#formLibro").on("submit", function (e) {
    e.preventDefault();
    const id = $("#libroId").val();
    const esEdicion = id !== "";

    const datos = {
      id: id,
      accion: esEdicion ? "editar" : "crear",
      titulo: $("#libroTitulo").val(),
      autor: $("#libroAutor").val(),
      categoria_id: $("#libroCategoria").val(),
      anio_publicacion: $("#libroAnio").val(),
      isbn: $("#libroIsbn").val(),
      editorial: $("#libroEditorial").val(),
      paginas: $("#libroPaginas").val(),
      disponible: $("#libroDisponible").val(),
      sinopsis: $("#libroSinopsis").val(),
    };

    $.ajax({
      url: API_LIBROS,
      method: esEdicion ? "PUT" : "POST",
      contentType: "application/json",
      data: JSON.stringify(datos),
      dataType: "json",
      success: function (res) {
        modalLibro.hide();
        mostrarAlerta(res.mensaje || "Operación exitosa.", "success");
        cargarLibros();
      },
      error: function (xhr) {
        const msg = xhr.responseJSON?.error || "Error al guardar el libro.";
        alert(msg);
      },
    });
  });

  $(document).on("click", ".btn-detalle", function () {
    const id = Number($(this).data("id"));
    const libro = librosCache.find((l) => Number(l.id) === id);
    if (!libro) return;

    $("#detalleTitulo").text(libro.titulo);
    $("#detalleCategoria").text(libro.categoria_nombre);
    $("#detalleMeta").text(`${libro.autor} · ${libro.editorial} (${libro.anio_publicacion}) · ${libro.paginas} págs.`);
    $("#detalleSinopsis").text(libro.sinopsis);
    modalDetalle.show();
  });

  $(document).on("click", ".btn-toggle", function () {
    const id = $(this).data("id");
    $.ajax({
      url: API_LIBROS,
      method: "PUT",
      contentType: "application/json",
      data: JSON.stringify({ id: id, accion: "toggle" }),
      success: function (res) {
        mostrarAlerta(res.mensaje, "info");
        cargarLibros();
      },
      error: function (xhr) {
        mostrarAlerta(xhr.responseJSON?.error || "No autorizado.", "danger");
      },
    });
  });

  $(document).on("click", ".btn-eliminar", function () {
    const id = $(this).data("id");
    if (!confirm("¿Seguro que deseas eliminar este libro del catálogo?")) return;

    $.ajax({
      url: `${API_LIBROS}?id=${id}`,
      method: "DELETE",
      success: function (res) {
        mostrarAlerta(res.mensaje, "warning");
        cargarLibros();
      },
      error: function (xhr) {
        mostrarAlerta(xhr.responseJSON?.error || "No autorizado.", "danger");
      },
    });
  });

  verificarSesion();
  cargarLibros();
});