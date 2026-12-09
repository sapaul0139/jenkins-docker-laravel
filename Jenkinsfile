pipeline {
    agent any

    // Check GitHub for new commits about every 2 minutes
    triggers { pollSCM('H/2 * * * *') }

    environment {
        PI      = 'deploy@192.168.1.10'
        APP_DIR = '/home/deploy/myapp'
        APP_URL = 'http://192.168.1.10:8081'   // must match the port in docker-compose.yml
    }

    options {
        timestamps()
        disableConcurrentBuilds()
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Copy to Server') {
            steps {
                sshagent(credentials: ['pi-ssh']) {
                    sh '''
                      ssh -o StrictHostKeyChecking=no $PI "mkdir -p $APP_DIR"
                      rsync -az --delete \
                        --exclude .git \
                        --exclude vendor \
                        --exclude node_modules \
                        --exclude .env \
                        --exclude storage/logs \
                        -e "ssh -o StrictHostKeyChecking=no" ./ $PI:$APP_DIR/
                    '''
                }
            }
        }

        stage('Build and Start') {
            steps {
                sshagent(credentials: ['pi-ssh']) {
                    sh '''
                      ssh -o StrictHostKeyChecking=no $PI \
                        "cd $APP_DIR && docker compose up -d --build"
                    '''
                }
            }
        }

        stage('Test') {
            steps {
                sshagent(credentials: ['pi-ssh']) {
                    sh '''
                      ssh -o StrictHostKeyChecking=no $PI \
                        "cd $APP_DIR && docker compose exec -T app php artisan test"
                    '''
                }
            }
        }

        stage('Migrate') {
            steps {
                sshagent(credentials: ['pi-ssh']) {
                    sh '''
                      ssh -o StrictHostKeyChecking=no $PI \
                        "cd $APP_DIR && docker compose exec -T app php artisan migrate --force"
                    '''
                }
            }
        }

        stage('Health Check') {
            steps {
                sh '''
                  sleep 5
                  curl -fsS --retry 5 --retry-delay 3 $APP_URL > /dev/null
                  echo "App is responding at $APP_URL"
                '''
            }
        }
    }

    post {
        success {
            echo "Deployed successfully: $APP_URL"
        }
        failure {
            echo 'Deploy failed. Open Console Output to see which stage broke.'
        }
    }
}
