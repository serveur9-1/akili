// const passport = require("passport");
// const localStrategy = require("passport-local").Strategy;
// const mongoose = require("mongoose");
// const bcrypt = require("bcrypt");
// const AgenceModel = require("../models/agence/agence.model");
// const User = mongoose.model("User");
// const Profil = mongoose.model("Profil");

// passport.use(
// 	new localStrategy(
// 		{
// 			usernameField: "email",
// 			passReqToCallback: true,
// 		},
// 		(req, email, password, done) => {
// 			User.findOne(
// 				{
// 					email,
// 				},
// 				async (err, user) => {
// 					if (user) {
// 						let verifPass = await bcrypt.compare(password, user?.password);

// 						if (verifPass === false) {
// 							// Wrong password
// 							return done(null, false, {
// 								status: false,
// 								message: "Mot de passe incorrect",
// 							});
// 						}
						
// 						if (!err && user && verifPass) {
// 							// authentication succeeded

// 							/* if(user.status === false) {
// 								return done(null, false, {
// 									status: false,
// 									message: "Votre compte n'est pas actif, veuillez l'activer",
// 								});
// 							} */

// 							req.session.users = {
// 								email: user.email,
// 								username: user.username ? user.username : "",
// 								type: user.type,
// 							};
// 							if (user?.type === "EMPLOYER") {
// 								const getUser = await Profil.findOne({
// 									idUser: user?._id,
// 								}).populate("idRole");
// 								if (getUser === null) {
// 									return done(null, false, {
// 										status: false,
// 										message:
// 											"Des informations sont manquante chez l'utilisateur",
// 									});
// 								}

// 								req.session.users.role = getUser?.idRole?.name;
// 							}

// 							console.log("Session", req.session);
// 							console.log("Session ID", req.sessionID);
// 							user.save();
// 							return done(null, user);
// 						}
// 					}
// 					if (err) {
// 						let errors = {
// 							errUser: err,
// 						};
// 						return done(JSON.stringify(errors));
// 					} else if (!user) {
// 						// unknown user
// 						return done(null, false, {
// 							status: false,
// 							message:
// 								"Utilisateur non reconnu. Veuillez vérifier votre adresse mail",
// 						});
// 					}
// 				}
// 			);
// 		}
// 	)
// );

// passport.use(
// 	"agence-local",
// 	new localStrategy(
// 		{
// 			usernameField: "reference",
// 			passReqToCallback: true,
// 		},
// 		(req, reference, password, done) => {
// 			AgenceModel.findOne(
// 				{
// 					reference,
// 				},
// 				async (err, agence) => {
// 					console.log('==============trouvé======================');
// 					console.log(agence);
// 					console.log('====================================');
// 					if (agence) {
// 						if (!agence.verifyPassword(password)) {
// 							// Wrong password
// 							return done(null, false, {
// 								status: false,
// 								message: "Mot de passe incorrect",
// 							});
// 						} else if (!err && agence && agence.verifyPassword(password)) {
// 							// authentication succeeded
// 							req.session.agences = {
// 								reference: agence.reference,
// 								name: agence.name,
// 								geolocalisation: agence.geolocalisation,
// 								address: agence.address,
// 								status: agence.status,
// 							};

// 							console.log("Session", req.session);
// 							console.log("Session ID", req.sessionID);
// 							agence.save();
// 							return done(null, agence);
// 						}
// 					}
// 					if (err) {
// 						let errors = {
// 							errUser: err,
// 						};
// 						return done(JSON.stringify(errors));
// 					} else if (!agence) {
// 						// unknown user
// 						return done(null, false, {
// 							status: false,
// 							message: "Agence non reconnu. Veuillez vérifier votre référence",
// 						});
// 					}
// 				}
// 			);
// 		}
// 	)
// );
