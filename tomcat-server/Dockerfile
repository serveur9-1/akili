FROM tomcat:9.0.21

RUN cd /tmp

RUN wget https://dev.mysql.com/get/Downloads/Connector-J/mysql-connector-j_8.0.31-1ubuntu20.04_all.deb
RUN chmod 777 mysql-connector-j_8.0.31-1ubuntu20.04_all.deb 
RUN apt install ./mysql-connector-j_8.0.31-1ubuntu20.04_all.deb

ADD ./dependencies/mysql-connector-java-5.1.42.jar /usr/local/tomcat/lib