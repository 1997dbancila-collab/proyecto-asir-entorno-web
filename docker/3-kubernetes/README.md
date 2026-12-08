# Migración a Kubernetes

El stack de Swarm se convirtió a manifiestos de Kubernetes con **Kompose** y se aplicó con `kubectl`.

```bash
# Instalar Kompose
curl -L https://github.com/kubernetes/kompose/releases/download/v1.26.0/kompose-linux-amd64 -o kompose
sudo chmod +x kompose
sudo mv ./kompose /usr/local/bin/kompose

# Convertir el docker-compose a manifiestos
kompose -f ../2-swarm/dha.yml convert
# Genera: db-deployment.yaml, db-service.yaml, php-deployment.yaml, php-service.yaml,
#         phpmyadmin-deployment.yaml, phpmyadmin-service.yaml, lmap_net-networkpolicy.yaml

# Desplegar y comprobar
kubectl apply -f .
kubectl get pods
```

Resultado: los tres pods (`db`, `php`, `phpmyadmin`) en estado `Running`.
