import { EndPoint } from "../helpers/endpoint/EndPoint.js"; 

const endpoint = new EndPoint('https://api.sprl.local/factoryapi/');
const passKey = document.querySelector('meta[name="key"]').content;

export const {list} = await endpoint.get('endpoint/assurance/list/',{}, passKey);
