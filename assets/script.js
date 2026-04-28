
// Lógica de UI
document.addEventListener('DOMContentLoaded', function () {
    M.Tabs.init(document.querySelectorAll('.tabs'));
    M.Modal.init(document.querySelectorAll('.modal'));
    M.FormSelect.init(document.querySelectorAll('select'));
    M.Sidenav.init(document.querySelectorAll('.sidenav'));
});

// Simulación de navegación entre Plazas y Productos
function abrirPlaza(nombre, imagen) {
    document.getElementById('lista-plazas-container').style.display = 'none';
    document.getElementById('detalles-plaza').style.display = 'block';
    document.getElementById('nombre-plaza-titulo').innerText = nombre;
    document.getElementById('img-plaza-detalle').src = imagen;
}

function volverADirectorio() {
    document.getElementById('lista-plazas-container').style.display = 'block';
    document.getElementById('detalles-plaza').style.display = 'none';
}

// Lógica de Carrito / Lista
let carrito = [];

function agregarALista(nombre, precio) {
    const itemExistente = carrito.find(item => item.nombre === nombre);
    if (itemExistente) {
        itemExistente.cantidad++;
    } else {
        carrito.push({ nombre, precio, cantidad: 1 });
    }
    actualizarTabla();
    M.toast({ html: `Agregado: ${nombre}`, classes: 'rounded green' });
}

function eliminarDeLista(nombre) {
    carrito = carrito.filter(item => item.nombre !== nombre);
    actualizarTabla();
}

function cambiarCantidad(nombre, nuevaCantidad) {
    const item = carrito.find(item => item.nombre === nombre);
    if (item) {
        item.cantidad = parseInt(nuevaCantidad) || 0;
        actualizarTabla();
    }
}

function actualizarTabla() {
    const tbody = document.getElementById('cart-table-body');
    tbody.innerHTML = '';
    let totalGeneral = 0;

    carrito.forEach(item => {
        const subtotal = item.precio * item.cantidad;
        totalGeneral += subtotal;
        tbody.innerHTML += `
                    <tr>
                        <td>${item.nombre}</td>
                        <td>$${item.precio.toLocaleString()}</td>
                        <td>
                            <input type="number" value="${item.cantidad}" min="1" 
                            style="width: 60px; height: 30px;" 
                            oninput="cambiarCantidad('${item.nombre}', this.value)">
                        </td>
                        <td style="font-weight:bold;">$${subtotal.toLocaleString()}</td>
                        <td class="no-pdf"><a href="#!" class="red-text" onclick="eliminarDeLista('${item.nombre}')"><i class="material-icons">delete</i></a></td>
                    </tr>
                `;
    });

    document.getElementById('total-price').innerText = '$' + totalGeneral.toLocaleString();
}

// FUNCIÓN PARA DESCARGAR PDF
function descargarListaPDF() {
    if (carrito.length === 0) {
        M.toast({ html: 'La lista está vacía', classes: 'rounded red' });
        return;
    }

    const element = document.getElementById('contenido-pdf');
    const header = document.getElementById('header-pdf-print');
    const deleteButtons = document.querySelectorAll('.no-pdf');

    // Preparar para el PDF: Mostrar encabezado oculto y quitar columna borrar
    header.style.display = 'block';
    deleteButtons.forEach(btn => btn.style.display = 'none');

    const opt = {
        margin: 0.5,
        filename: 'mi-mercado-local.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save().then(() => {
        // Restaurar vista original
        header.style.display = 'none';
        deleteButtons.forEach(btn => btn.style.display = '');
    });
}



// Lógica para mostrar campos según tipo de usuario en registrarme

function mostrarCampos(tipo) {
    const secVendedor = document.getElementById('seccion_vendedor');
    const secComprador = document.getElementById('seccion_comprador');

    if (tipo === 'vendedor') {
        secVendedor.style.display = 'block';
        secComprador.style.display = 'none';
        // Podrías hacer que los inputs de vendedor sean "required" aquí si quieres
    } else {
        secVendedor.style.display = 'none';
        secComprador.style.display = 'block';
    }
}


//editar plaza

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar modales de Materialize
    var elems = document.querySelectorAll('.modal');
    M.Modal.init(elems);

    const botonesEditar = document.querySelectorAll('.btn-editar-empresa');
    
    botonesEditar.forEach(boton => {
        boton.addEventListener('click', function() {
            // Llenar los campos del modal con los datos del botón
            document.getElementById('edit_codigo').value = this.getAttribute('data-codigo');
            document.getElementById('edit_nombre').value = this.getAttribute('data-nombre');
            document.getElementById('edit_nit').value = this.getAttribute('data-nit');
            document.getElementById('edit_direccion').value = this.getAttribute('data-direccion');
            document.getElementById('edit_telefono').value = this.getAttribute('data-telefono');

            // Forzar a Materialize a subir los labels (para que no se encimen con el texto)
            M.updateTextFields();
        });
    });
});

