# Deployment Guide

Steps to provision one EC2, configure it with Ansible and deploy the app.

1. Terraform

```
cd terraform
terraform init
terraform apply -auto-approve -var 'key_name=your-key-name'
```

Copy the `public_ip` output value.

2. Update Ansible inventory

Replace `{{ ec2_public_ip }}` in `ansible/hosts.ini` with the public IP.

3. Run Ansible

```
chmod 600 ansible/ansible.pem
ansible-playbook -i ansible/hosts.ini ansible/site.yml --private-key ansible/ansible.pem
```

4. Access app

Open http://<EC2_PUBLIC_IP>/ in your browser.
