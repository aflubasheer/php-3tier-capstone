pipeline {
    agent any

    environment {
        AWS_REGION     = 'us-west-2'
        ECR_REGISTRY   = '788842771374.dkr.ecr.us-west-2.amazonaws.com'
        ECR_REPO       = 'php-3tier-capstone'
        K8S_HOST       = '35.88.180.71'
        K8S_USER       = 'ec2-user'
        HELM_RELEASE   = 'php-3tier'
        HELM_CHART_DIR = '/home/ec2-user/php-3tier/helm/php-3tier'
    }

    stages {
        stage('Build & Push to ECR') {
            steps {
                sh '''
                    set -e
                    IMAGE_TAG="${BUILD_NUMBER}"
                    FULL_IMAGE="${ECR_REGISTRY}/${ECR_REPO}:${IMAGE_TAG}"
                    LATEST_IMAGE="${ECR_REGISTRY}/${ECR_REPO}:latest"

                    aws ecr get-login-password --region "${AWS_REGION}" | docker login --username AWS --password-stdin "${ECR_REGISTRY}"
                    docker build -t "${FULL_IMAGE}" -t "${LATEST_IMAGE}" .
                    docker push "${FULL_IMAGE}"
                    docker push "${LATEST_IMAGE}"
                '''
            }
        }

        stage('Deploy to Kubernetes via Helm') {
            steps {
                withCredentials([sshUserPrivateKey(credentialsId: 'k8s-node-key', keyFileVariable: 'SSH_KEY_FILE', usernameVariable: 'SSH_USER')]) {
                    sh '''
                        set -e
                        IMAGE_TAG="${BUILD_NUMBER}"
                        ECR_PASS=$(aws ecr get-authorization-token --region "${AWS_REGION}" --query 'authorizationData[0].authorizationToken' --output text | base64 -d | cut -d: -f2)

                        ssh -i "${SSH_KEY_FILE}" -o StrictHostKeyChecking=no "${SSH_USER}@${K8S_HOST}" "mkdir -p /home/ec2-user/php-3tier"
                        scp -i "${SSH_KEY_FILE}" -o StrictHostKeyChecking=no -r helm/php-3tier "${SSH_USER}@${K8S_HOST}:/home/ec2-user/php-3tier/"

                        ssh -i "${SSH_KEY_FILE}" -o StrictHostKeyChecking=no "${SSH_USER}@${K8S_HOST}" "
                            set -e
                            kubectl delete secret ecr-secret --ignore-not-found
                            kubectl create secret docker-registry ecr-secret \\
                              --docker-server=${ECR_REGISTRY} \\
                              --docker-username=AWS \\
                              --docker-password='${ECR_PASS}'

                            helm upgrade --install ${HELM_RELEASE} ${HELM_CHART_DIR} \\
                              --set image.repository=${ECR_REGISTRY}/${ECR_REPO} \\
                              --set image.tag=${IMAGE_TAG}

                            kubectl rollout status deployment/php-app --timeout=120s
                            kubectl get pods,svc -o wide
                        "
                    '''
                }
            }
        }
    }
}
