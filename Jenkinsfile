pipeline {
  agent any

  environment {
    AWS_DEFAULT_REGION = "${env.AWS_DEFAULT_REGION ?: 'us-east-1'}"
  }

  stages {
    stage('Checkout') {
      steps { checkout scm }
    }

    stage('Terraform Init & Apply') {
      steps {
        withEnv(["AWS_ACCESS_KEY_ID=${env.AWS_ACCESS_KEY_ID}", "AWS_SECRET_ACCESS_KEY=${env.AWS_SECRET_ACCESS_KEY}"]){
          sh 'cd terraform && terraform init -input=false'
          sh 'cd terraform && terraform apply -auto-approve'
        }
      }
    }

    stage('Ansible Deploy') {
      steps {
        // assumes Jenkins has the private key or uses credentials
        sh 'ansible-playbook -i ansible/hosts.ini ansible/site.yml --private-key ansible/ansible.pem'
      }
    }
  }

  post {
    always { archiveArtifacts artifacts: '**/terraform/*.tfstate*', allowEmptyArchive: true }
  }
}
