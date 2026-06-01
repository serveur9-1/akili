# Core_akipayauthmodule

### core service akipayauthmodule

[1] build
sudo docker build . -t mqashdockerid/core_pay_akipayauthmodule
[2] run container
sudo docker run -p 7500:7500 -d mqashdockerid/core_pay_akipayauthmodule
[3] stop container
sudo docker stop  idcontainer
[4] pushing images
4.1. login
sudo docker login -u mqashdockerid
4.2. push
sudo docker push mqashdockerid/core_pay_akipayauthmodule

    exple:     sudo docker push mqashdockerid/core_pay_akipayauthmodule

---

delete docker image

docker rmi <your-image-id>

delete container

docker rm <your-containrt-id>

[5] pulling images
sudo docker pull mqashdockerid/core_pay_akipayauthmodule

exple: sudo docker pull mqashdockerid/core_pay_akipayauthmodule

[6] exec docker
[a] sudo docker exec -it sh

### monitoring of app

[a] sudo docker exec -it pm2 monit // Monitoring CPU/Usage of each process
[b] sudo docker exec -it pm2 list // Listing managed processes
[c] sudo docker exec -it pm2 show // Get more information about a process
[d] sudo docker exec -it pm2 reload all // 0sec downtime reload all applications

important
for all developper
use
[$] 'loggers' functions (info, warn, error) for log application
[$] 'respond' function to return data and success traitement
[$] 'resject' function to return data and fail traitmement

setup application

Develop

## Richard.k

chief dev departement
akili dev departement

## kambel.k

## akili dataScientist

## Data Departement
