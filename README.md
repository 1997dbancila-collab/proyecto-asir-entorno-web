# Creación y monitorización de un entorno web

Proyecto final del ciclo de **Administración de Sistemas Informáticos en Red (ASIR)** en el Institut Sa Palomera (2024), hecho en grupo y con más de 400 horas de trabajo. Montamos una infraestructura completa por partes: virtualización, webs, contenedores, monitorización, automatización, IoT, un CPD y la nube. Cada parte se apoya en la anterior.

**Equipo**: Dennis Bancila, Alex Fuertes y Hemant Mansukhani.

## Mis partes

| Parte | Carpeta |
| --- | --- |
| Contenedores: Docker Compose, Docker Swarm y Kubernetes | [`docker/`](docker/) |
| Automatización con Ansible y alertas por correo | [`ansible/`](ansible/) |
| Tienda online con WordPress | [`webs2-wordpress/`](webs2-wordpress/) |
| App de gestión de profesores con Power Apps | [`webs2-powerapps/`](webs2-powerapps/) |

## Todo el proyecto

| Parte | Tecnologías | Dónde |
| --- | --- | --- |
| Virtualización | Proxmox VE | Capturas abajo |
| Webs 1: formularios con login y alta de profesores | PHP, HTML, CSS, MySQL, PHPMailer | [`webs1-formularios/`](webs1-formularios/) |
| Webs 2: tienda online y app de profesores | WordPress, WooCommerce, Power Apps | [`webs2-wordpress/`](webs2-wordpress/), [`webs2-powerapps/`](webs2-powerapps/) |
| Contenedores | Docker Compose, Docker Swarm, Kubernetes, Kompose | [`docker/`](docker/) |
| Automatización | Ansible, Ansible Vault | [`ansible/`](ansible/) |
| Monitorización | Zabbix: alertas por correo, scripts en Bash, dashboards e informes diarios en PDF | Capturas abajo |
| IoT | Home Assistant, sensores de movimiento, humo, temperatura y humedad | Capturas abajo |
| CPD | Diseño para un hotel (red en 3 capas, seguridad física, presupuesto) e instalación de dos racks TOR con VLANs y Spanning Tree | Capturas abajo |
| Nube | AWS: EC2, RDS, CloudFront, IAM, CloudWatch, balanceadores y Auto Scaling | — |

## Capturas

| | |
| --- | --- |
| ![Máquinas virtuales en Proxmox](img/proxmox-maquinas.jpg) | ![Dashboards de Zabbix](img/zabbix-dashboards.jpg) |
| Máquinas virtuales en Proxmox | Dashboards de Zabbix |
| ![Diseño del montaje IoT](img/iot-diseno.jpg) | ![Red del CPD en 3 capas](img/cpd-red-3-capas.jpg) |
| Diseño lógico y electrónico del IoT | Red del CPD en 3 capas con VLANs |
| ![VLANs y Spanning Tree](img/cpd-vlans-spanning-tree.jpg) | ![Tienda en WordPress](img/wordpress-productos.jpg) |
| Configuración final: VLANs y Spanning Tree | Productos de la tienda en WordPress |

## Nota sobre seguridad

El código se publica sin credenciales: las contraseñas y los correos reales se han sustituido por variables de entorno, ficheros `.example` o valores de ejemplo. Las IP que aparecen son de la red interna del laboratorio.
