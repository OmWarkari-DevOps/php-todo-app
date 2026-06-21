Usage:

1. Update `ansible/hosts.ini` with the EC2 public IP (or use the template variable replacement).
2. Ensure `ansible/ansible.pem` is the private key file with correct permissions (`chmod 600 ansible/ansible.pem`).
3. Run:

```
ansible-playbook -i ansible/hosts.ini ansible/site.yml --private-key ansible/ansible.pem
```
