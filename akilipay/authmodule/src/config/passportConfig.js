const passport = require("passport");
const localStrategy = require("passport-local").Strategy;
const mongoose = require("mongoose");
const bcrypt = require("bcrypt");
const User = mongoose.model("User");
//const Profil = mongoose.model("Profil");

passport.use(new localStrategy({usernameField: 'merchandId',passwordField: 'password'},(merchandId, password, done) => {
			console.log("hello")
			User.findOne({username:merchandId},async (err, user) => {
					if (user) {
						console.log(user)
						let verifPass = await bcrypt.compare(password, user?.password);
						if (verifPass === false) {
							// Wrong password
							return done(null, false, {
								status: false,
								message: "verifiez votre passe secret",
							});
						} else if (!err && user && verifPass) {
							// authentication succeeded
						
							user.save();
							return done(null, user);
						}
					}
					if (err) {
						let errors = {
							errUser: err,
						};
						return done(JSON.stringify(errors));
					} else if (!user) {
						// unknown user
						return done(null, false, {
							status: false,
							message:"Utilisateur non reconnu. Veuillez vérifier vos parametres"});
					}
				}
			);
		}
	)
);