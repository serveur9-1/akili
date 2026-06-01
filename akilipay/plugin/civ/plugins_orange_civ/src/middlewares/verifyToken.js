var jwt = require("jsonwebtoken"); // used to create, sign, and verify tokens
var config = require("../config/config"); // get our config file

const getToken = (header) => {
	// console.log("le tokeniu est :",header)
	if (typeof header != "string") return null;

	const arr = header.split(" ");
	if (arr.length != 2) return null;

	const r = arr[1];
	if (r.includes("Bearer ") == true) return null;

	if (r.length == 0) return null;

	return r;
};

const getRefToken = (header) => {
	// console.log("le tokeniu est :",header)
	if (typeof header != "string") return null;

	const arr = header.split(" ");
	if (arr.length != 2) return null;

	const r = arr[1];
	if (r.includes("Bearer ") == true) return null;

	if (r.length == 0) return null;

	return r;
};

function verifyToken(req, res, next) {
	// check header or url parameters or post parameters for token
	var token;
	if ("authorization" in req.headers) {
		token = getToken(req.headers["authorization"]);
	}
	//  console.log("le token est :",token)
	if (!token)
		return res
			.status(403)
			.send({ status: false, auth: false, message: "No token provided." });

	// verifies secret and checks exp
	jwt.verify(token, process.env.JWT_SECRET, function (err, decoded) {
		if (err) {
			//  console.log(err)
			return res
				.status(500)
				.send({ auth: false, message: "Failed to authenticate token." });
		}

		// if everything is good, save to request for use in other routes
		req.users = decoded;
		next();
	});
}

module.exports = verifyToken;
