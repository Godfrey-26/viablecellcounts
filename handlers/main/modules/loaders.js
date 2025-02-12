import { EndPoint } from "../helpers/endpoint/EndPoint.js";

const endpoint = new EndPoint('https://api.sprl.local/factoryapi/');

export const {list} = await endpoint.get('endpoint/assurance/list/');

