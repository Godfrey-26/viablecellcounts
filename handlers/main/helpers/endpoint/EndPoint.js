export class EndPoint
{
    constructor(baseUrl)
    {
        this.baseUrl = baseUrl;
    }



    async get(endpoint, params = {})
    {
        const url = new URL(endpoint, this.baseUrl);
        
        Object.keys(params).forEach(
            (key)=>
            url.searchParams.append(key, params[key]));
            
            const response = await fetch(url);
            
            return await response.json();
    }

    /**
     * Is post method to post data to an api call
     * @param {*} endpoint 
     * @param {*} data 
     * @returns promises
     */
    async post(endpoint, data={})
    {
        const response = await fetch( this.baseUrl + endpoint, {
           method: 'POST',
           headers: {'Content-Type':'application/json,charset=UTF-8'},
           body: JSON.stringify(data)
        });

        return await response.json();
    }
    /**
     * 
     * @param {*} data 
     * @returns 
     */
    async postData(data={})
    {
        const response = await fetch(this.baseUrl, {
            method: 'POST',
            headers: {'Content-Type':'application/json,charset=UTF-8'},
            body: JSON.stringify(data)
         });
 
         return await response.json();
    }
/**
 * 
 * @param {*} endpoint 
 * @param {*} data 
 * @returns 
 */
    async put(endpoint, data={})
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'PUT',
            headers: {'Content-Type':'application/json,charset=UTF-8'},
            body: JSON.stringify(data)
         });
 
         return await response.json();  
    }
/**
 * 
 * @param {*} endpoint 
 * @param {*} data 
 * @returns 
 */
    async patch(endpoint, data={})
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'PATCH',
            headers: {'Content-Type':'application/json,charset=UTF-8'},
            body: JSON.stringify(data)
         });
 
         return await response.json();  
    }
/**
 * 
 * @param {*} endpoint 
 * @param {*} data 
 * @returns 
 */
    async deleteRecords(endpoint, data={})
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'DELETE',
            headers: {'Content-Type':'application/json,charset=UTF-8'},
            body: JSON.stringify(data)
         });
         
         return await response.json();  
    }
  /**
   * 
   * @param {*} endpoint 
   * @returns 
   */
    async deleteRecord(endpoint)
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'DELETE',
         });
 
         return await response.json();  
    }

    async putRecord(endpoint, params = {})
    {
        const url = new URL(endpoint, this.baseUrl);
        
        Object.keys(params).forEach(
            (key)=>
            url.searchParams.append(key, params[key]));
         
            const response = await fetch(url,{method: 'PUT'});
            
            return await response.json();
    }

    async instantPost(endpoint, params={})
    {
        const url = new URL(endpoint, this.baseUrl);
        Object.keys(params).forEach(
            (key)=>
            url.searchParams.append(key, params[key]));
            
         
            const response = await fetch(url,{method: 'POST'});
            
            return await response.json();
    }
}
