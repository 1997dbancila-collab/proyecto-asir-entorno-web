# Ansible · automatización y alertas por correo

Un nodo de control con Ansible gestiona las tres máquinas virtuales del proyecto (`docker1`, `docker2`, `webs2`). Las credenciales SSH y la contraseña SMTP están cifradas en un **Ansible Vault** (`group_vars/all.yml`), así que cada playbook se lanza con `--ask-vault-pass`.

| Playbook | Qué hace |
| --- | --- |
| `check_connection.yml` | Comprueba que cada máquina responde por SSH. Si alguna cae, envía un correo al administrador. |
| `check_network.yml` | Hace ping a cada máquina. Si alguna no responde, avisa por correo. |
| `update_package.yml` | Comprueba la conexión, ejecuta `apt-get update` como root y envía un correo con el resultado o con el fallo. |

```bash
sudo apt-get install ansible
ansible-galaxy collection install community.general   # módulo de correo
ansible-vault create group_vars/all.yml               # ver all.yml.example
ansible-inventory -i hosts.yml --list -y
ansible-playbook -i hosts.yml check_connection.yml --ask-vault-pass
```

![check_connection detectando una máquina caída](../img/ansible-check-connection.png)
