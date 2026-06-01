# Stage 1
FROM node:16.3.0 as builder

# Create app directory
WORKDIR /usr/src/app

# Install app dependencies
# A wildcard is used to ensure both package.json AND package-lock.json are copied
COPY package.json .

# Install any needed packages
RUN npm install
RUN npm install -g nodemon

# Bundle app source
COPY . .

# Stage 2 build
FROM node:16.3.0-alpine
WORKDIR /usr/src/app

COPY --from=builder /usr/src/app .

EXPOSE 7600

CMD [ "npm", "start" ]
