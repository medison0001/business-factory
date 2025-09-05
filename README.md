# 💻 Proyecto Universitario: Sistema de Facturación Electrónica (PHP MVC)

Este repositorio contiene un sistema de **facturación electrónica** desarrollado como proyecto universitario.  
Fue construido en **PHP nativo** siguiendo el patrón **Modelo-Vista-Controlador (MVC)** y se integró con un **proveedor autorizado de facturación electrónica** en un ambiente de pruebas.

---

## 🚀 Objetivos del proyecto

- Desarrollar un sistema básico de facturación electrónica.  
- Implementar la arquitectura **MVC** para organizar el código.  
- Integrar con un **proveedor autorizado** (The Factory) en ambiente de pruebas.  
- Aplicar conceptos de seguridad, autenticación y manejo de correos electrónicos.  

---

## 🧩 Características principales

✅ **Gestión de facturas electrónicas** (crear, emitir, enviar al proveedor autorizado).  
✅ **Integración con The Factory** → librería de conexión incluida en `libs/IntegracionTheFactory/`.  
✅ **Envío de correos electrónicos** con **PHPMailer**.  
✅ **Autenticación de usuarios** y validación con **reCAPTCHA**.  
✅ **Organización en capas (MVC)** con controladores en `controller/`.  
✅ **Configuración sencilla** desde `config.php`.  

---

## 📂 Estructura del proyecto

- `index.php` → punto de entrada del sistema.  
- `config.php` → configuración global de la aplicación.  
- `controller/` → lógica de negocio y controladores (`catalog.controller.php`, `issue.controller.php`, etc.).  
- `libs/` → librerías externas y de integración:  
  - `facturacion_electronica.php` → lógica para facturación.  
  - `IntegracionTheFactory/` → integración con proveedor autorizado.  
  - `PHPMailer/` → envío de correos.  
  - `recaptchalib.php` → validación de seguridad.  
- `.htaccess` → configuración de rutas amigables.  

---

## ⚙️ Tecnologías utilizadas

- **Lenguaje**: PHP (nativo, sin frameworks).  
- **Arquitectura**: MVC.  
- **Proveedor de facturación**: The Factory (ambiente de pruebas).  
- **Correo**: PHPMailer.  
- **Base de datos**: MySQL/MariaDB (no incluida en este repo).  

---

## 📝 Notas personales

- Este proyecto fue parte de mi formación universitaria.  
- El ambiente estaba configurado para **pruebas**, no producción.  
- Fue mi primer acercamiento a **integraciones externas** mediante webservices en PHP.  
- Me ayudó a afianzar conceptos de **MVC, seguridad y manejo de librerías externas**.  

---

✨ Aunque fue un proyecto académico, representó un gran aprendizaje en el desarrollo de sistemas de facturación electrónica.
