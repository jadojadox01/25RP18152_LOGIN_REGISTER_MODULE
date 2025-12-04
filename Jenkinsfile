pipeline {
    agent any

    stages {
        stage('Build') {
            steps {
                echo 'Build stage is running'
            }
        }

        stage('Test') {
            steps {
                echo 'Test stage is running'
            }
        }

        stage('Deploy') {
            steps {
                echo 'Deploy stage is running'
            }
        }

        stage('Monitor') {
            steps {
                echo 'Monitor stage is running'
            }
        }
    }

    post {
        always {
            echo 'Pipeline completed'
        }
    }
}
