# Docker · de Compose a Swarm y Kubernetes

El mismo entorno LAMP (PHP + Apache, MySQL y phpMyAdmin) en tres pasos, cada uno sobre el anterior.

| Fase | Carpeta | Qué se hizo |
| --- | --- | --- |
| 1 | `1-compose/` | Entorno multi-contenedor con Docker Compose (`dha.yml`) |
| 2 | `2-swarm/` | Clúster Swarm con dos máquinas (Docker1 manager, Docker2 worker) y despliegue como stack |
| 3 | `2-swarm/` | Seguridad en Swarm: contraseña en Docker secret, red overlay propia, imágenes actualizadas y solo un nodo manager |
| 4 | `3-kubernetes/` | Conversión a manifiestos con Kompose y despliegue con `kubectl` |

```bash
# Compose
cd 1-compose && cp env.example .env && docker compose -f dha.yml up -d

# Swarm
docker swarm init --advertise-addr <IP_MANAGER>        # en Docker1
docker swarm join --token <TOKEN> <IP_MANAGER>:2377     # en Docker2
echo "TU_CONTRASEÑA" | docker secret create mysql_root_password -
docker stack deploy --prune --with-registry-auth --resolve-image=always --compose-file 2-swarm/dha.yml my_lmap
docker service ls
```

![Servicios del stack en Swarm](../img/swarm-servicios.png)

![Pods en Kubernetes](../img/kubernetes-pods.png)
