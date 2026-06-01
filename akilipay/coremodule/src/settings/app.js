
require('../config/config');
require('../models/db.config');
require('../config/passportConfig');
const loggers = require('../logger/logger');
const express = require('express');
const cors = require('cors');
const passport = require('passport');
const path = require('path');
const morgan = require('morgan');
const moment = require('moment');
const helmet = require("helmet");
const uuid = require('uuid').v4
const session = require('express-session')
const MongoDBStore = require('connect-mongodb-session')(session);

const storeSession = new MongoDBStore({
    uri: process.env.MONGODB_URI,
    collection: 'sessions'
});

const whitelist = ['http://localhost:4200', 'http://localhost:3000', 'http://127.0.0.1:4200'];

const corsOptions = {
    origin: function(origin, callback) {
        return callback(null, true); // allow all
        if (whitelist.indexOf(origin) !== -1) {
            return callback(null, true)
        } else {
            return callback(new Error('Not allowed by CORS'))
        }
    },
}

var app = express();
process.setMaxListeners(0);

// morgan
app.use(morgan('dev'));
app.use(morgan('tiny', { stream: loggers.stream }));
// middleware
app.use(express.json());
app.use(express.urlencoded({
    extended: false
}));
app.use(cors(corsOptions));

// add & configure session middleware
app.use(session({
    secret: process.env.SESSION_SECRET,
    resave: false,
    saveUninitialized: true,
    unset: 'destroy',
    store: storeSession,
    name: 'cookUser',
    cookie: {
        expires: 30 * 1000
    },
    genid: (req) => {
        // Returns a random string to be used as a session ID
        return uuid()
    }
}));

app.use(passport.initialize());
app.use(passport.session());
//monit my server
app.use(require('express-status-monitor')());

app.set('view engine', 'pug');
app.use(express.static("public"));
app.set("views", path.join(__dirname, 'public/views'));

app.use(helmet());


//router
const currencyRouter = require('../routers/currency.router');
const countryRouter = require('../routers/country.router')
const addressRouter = require('../routers/address.router')

const userRouter = require('../routers/users.router');
const profileRouter = require('../routers/profile.router');
const clientRouter = require('../routers/client.route');

const merchantTypeRouter = require('../routers/merchant_type.router');
const merchantRouter = require('../routers/merchant.router');
const merchantServiceRouter = require('../routers/merchant_service.router');
const merchantServiceTypeRouter = require('../routers/merchant_service_type.router');

const transactionRouter = require('../routers/transaction.router');
const paymentMeanRouter = require('../routers/payment_mean.router');
const paymentModeRouter = require('../routers/payment_mode.router');

const subsciptionRouter = require('../routers/subscription.router');
const applicationRouter = require('../routers/application.router');


loggers.info(moment().format('DD MMMM YYYY à HH:mm'))
    // error handler
app.use((err, req, res, next) => {
    if (err.name === 'ValidationError') {
        var valErrors = [];
        Object.keys(err.errors).forEach(key => valErrors.push(err.errors[key].message));
        res.status(422).send(valErrors)
    } else {
        loggers.error(err);
        console.log(err)
    }
});

app.use('/api/transactions', transactionRouter);
app.use('/api/payment-means', paymentMeanRouter);
app.use('/api/payment-modes', paymentModeRouter);

app.use('/api/subsciptions', subsciptionRouter);
app.use('/api/applications', applicationRouter);

app.use('/api/merchants', merchantRouter);
app.use('/api/merchant-types', merchantTypeRouter);

app.use('/api/merchant-services', merchantServiceRouter);
app.use('/api/merchant-service-types', merchantServiceTypeRouter);

app.use('/api/users', userRouter);
app.use('/api/roles', userRouter);
app.use('/api/profils', profileRouter);
app.use('/api/clients', clientRouter);


app.use('/api/currencies', currencyRouter);
app.use('/api/countries', countryRouter);
app.use('/api/address', addressRouter);



loggers.warn('ENV ENTER:' + process.env.NODE_ENV);

module.exports = app;
