// Ejecutar después de que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', () => {
    // Cargar productos en el Panel de Administración
    if (document.getElementById('product-list')) {
        loadProducts();
    }

    // Manejar envío del formulario de productos
    const productForm = document.getElementById('product-form');
    if (productForm) {
        productForm.addEventListener('submit', (e) => {
            e.preventDefault();
            validateProductForm();
        });
    }

    // Manejar envío del formulario de contacto
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            sendContactForm();
        });
    }

    // Manejar envío del formulario de registro
    const registrationForm = document.getElementById('registration-form');
    if (registrationForm) {
        registrationForm.addEventListener('submit', (e) => {
            e.preventDefault();
            validateRegistrationForm();
        });
    }

    // Cargar productos dinámicamente en la página de productos
    if (document.getElementById('product-grid')) {
        loadPublicProducts();
    }
});

// Validar formulario de productos
function validateProductForm() {
    const price = document.getElementById('price').value;

    // Validar que el precio no sea negativo
    if (price < 0) {
        alert('El precio no puede ser negativo.');
        return;
    }

    // Si la validación pasa, enviar el formulario
    document.getElementById('product-form').submit();
}

// Validar formulario de registro
function validateRegistrationForm() {
    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    // Validar que el campo de usuario no esté vacío
    if (username.trim() === '') {
        alert('Por favor, complete el campo de usuario.');
        return;
    }

    // Validar que el correo electrónico tenga un formato correcto
    const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
    if (!emailPattern.test(email)) {
        alert('Por favor, ingrese un correo electrónico válido.');
        return;
    }

    // Validar que la contraseña tenga al menos una letra mayúscula
    const uppercasePattern = /[A-Z]/;
    if (!uppercasePattern.test(password)) {
        alert('La contraseña debe contener al menos una letra mayúscula.');
        return;
    }

    // Si todas las validaciones pasan, se puede enviar el formulario
    document.getElementById('registration-form').submit();
}

// CRUD Productos (Panel de Administración)
function loadProducts() {
    fetch('functions.php?action=fetch_products')
        .then((response) => {
            if (!response.ok) {
                throw new Error('Error al cargar los productos.');
            }
            return response.json();
        })
        .then((products) => {
            const productList = document.getElementById('product-list');
            productList.innerHTML = '';

            products.forEach((product) => {
                productList.innerHTML += `
                    <tr>
                        <td>${product.id}</td>
                        <td>${product.nombre}</td>
                        <td>${product.descripcion}</td>
                        <td>Bs ${parseFloat(product.precio).toFixed(2)}</td>
                        <td><img src="${product.imagen}" alt="${product.nombre}" style="width: 50px;"></td>
                        <td class="actions">
                            <button class="edit" onclick="editProduct(${product.id}, '${product.nombre}', '${product.descripcion}', ${product.precio}, '${product.imagen}')">Editar</button>
                            <button class="delete" onclick="deleteProduct(${product.id})">Eliminar</button>
                        </td>
                    </tr>
                `;
            });
        })
        .catch((error) => {
            console.error('Error al cargar productos:', error);
            alert("No se pudieron cargar los productos.");
        });
}

function saveProduct() {
    const productForm = document.getElementById('product-form');
    const formData = new FormData(productForm);
    formData.append('action', 'save_product');

    fetch('functions.php', {
        method: 'POST',
        body: formData,
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error('Error al guardar el producto.');
            }
            return response.text();
        })
        .then((result) => {
            alert(result);
            productForm.reset();
            loadProducts();
        })
        .catch((error) => {
            console.error('Error al guardar el producto:', error);
            alert("No se pudo guardar el producto.");
        });
}

function editProduct(id, name, description, price, image) {
    document.getElementById('product-id').value = id;
    document.getElementById('name').value = name;
    document.getElementById('description').value = description;
    document.getElementById('price').value = price;

    // Para el input de archivo, no se puede prellenar. Se mostrará el nombre al subir uno nuevo.
    alert('Si deseas cambiar la imagen, selecciona una nueva.');
}

function deleteProduct(id) {
    if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        fetch('functions.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete_product&id=${id}`,
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Error al eliminar el producto.');
                }
                return response.text();
            })
            .then((result) => {
                alert(result);
                loadProducts();
            })
            .catch((error) => {
                console.error('Error al eliminar el producto:', error);
                alert("No se pudo eliminar el producto.");
            });
    }
}

// Cargar productos en la página pública
function loadPublicProducts() {
    fetch('functions.php?action=fetch_products')
        .then((response) => {
            if (!response.ok) {
                throw new Error('Error al cargar productos públicos.');
            }
            return response.json();
        })
        .then((products) => {
            const productGrid = document.getElementById('product-grid');
            productGrid.innerHTML = '';

            products.forEach((product) => {
                productGrid.innerHTML += `
                    <div class="product-item">
                        <img src="${product.imagen}" alt="${product.nombre}" class="product-img">
                        <h3>${product.nombre}</h3>
                        <p>${product.descripcion}</p>
                        <p><strong>Precio:</strong> Bs ${parseFloat(product.precio).toFixed(2)}</p>
                    </div>
                `;
            });
        })
        .catch((error) => {
            console.error('Error al cargar productos públicos:', error);
            alert("No se pudieron cargar los productos.");
        });
}

// Enviar formulario de contacto
function sendContactForm() {
    const form = document.getElementById('contact-form');
    const formData = new FormData(form);

    fetch('functions.php', {
        method: 'POST',
        body: formData,
    })
        .then((response) => response.text())
        .then((result) => {
            document.getElementById('contact-response').textContent = result; // Mostrar mensaje
            form.reset(); // Limpiar el formulario
        })
        .catch((error) => {
            console.error('Error:', error);
            document.getElementById('contact-response').textContent = 'Hubo un error al enviar tu mensaje. Intenta nuevamente.';
        });
}