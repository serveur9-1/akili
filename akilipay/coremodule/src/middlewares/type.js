const jwt = require("jsonwebtoken");
const { logger } = require("../logger/logger");

const failed = "Action interdite pour le type de l’utilisateur";

const inTypes = (types, arg) => {
	const typesLowered = types; //.map(e => e.toLowerCase());
	// console.log(typesLowered)
	return typesLowered.includes(arg);
};

const isType = (type, arg) => {
	return type === arg; //.toLowerCase();
};

const f_type = (a) => {
	if (typeof a === "string") {
		return "string";
	}
	if (typeof a === "object" && Array.isArray(a)) {
		return "array";
	} else return null;
};

const getToken = (header) => {
	if (typeof header != "string") return null;

	const arr = header.split(" ");
	if (arr.length != 2) return null;

	const r = arr[1];
	if (r.includes("Bearer ") == true) return null;

	if (r.length == 0) return null;

	return r;
};
/**
 *
 * @param {*} types , an array of string or a single, string can be in UPPERCASE or lowercase
 */
const type = (types = null) => {
	if (types == null) {
		return (req, res, next) => {
			res.jsonp({ status: false, auth: false, message: failed });
		};
	}

	return (req, res, next) => {
		const token = getToken(req.headers["authorization"]);
		if (token == null)
			return res.jsonp({
				status: false,
				auth: false,
				message: "No token provided.",
			});
		else {
			try {
				const decoded = jwt.verify(token, process.env.JWT_SECRET);
				if ("type" in decoded == false) {
					//console.log("first")
					//console.log(decoded)
					return res.jsonp({ status: false, auth: false, message: failed });
				}

				let foo = false;
				if (f_type(types) == "string") foo = isType(types, decoded.type);
				if (f_type(types) == "array") foo = inTypes(types, decoded.type);
				//console.log(f_type(types))
				//console.log(isType(types, decoded.type))
				//console.log(types)
				//console.log(decoded.type)
				console.log(inTypes(types, decoded.type));
				if (foo == false) {
					//console.log("second")
					//console.log(decoded)
					return res.jsonp({ status: false, auth: false, message: failed });
				}

				if ("_id" in req == false) req._id = decoded._id;
				req.users = decoded;
				next();
			} catch (e) {
				logger.error(e.message);
				return res.jsonp({ status: false, auth: false, message: failed });
			}
		}
	};
};

module.exports.type = type;
