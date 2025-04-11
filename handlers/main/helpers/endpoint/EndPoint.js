export class EndPoint
{
    constructor(baseUrl)
    {
        this.baseUrl = baseUrl;
    }



    async get(endpoint, params = {}, token)
    {
        const url = new URL(endpoint, this.baseUrl);
        
        Object.keys(params).forEach(
            (key)=>
            url.searchParams.append(key, params[key]));
            
            const response = await fetch(url, 
                {
                 method : 'GET',
                 headers: {
                   'Authorization':'Key '+ token,
                   'Content-Type':'application/json,charset=UTF-8'
                  }
            });
            
            return await response.json();
    }

    /**
     * Is post method to post data to an api call
     * @param {*} endpoint 
     * @param {*} data 
     * @returns promises
     */
    async post(endpoint, data={}, token)
    {
        const response = await fetch( this.baseUrl + endpoint, {
           method: 'POST',
           headers: {
             'Authorization':'Bearer '+ token,
            'Content-Type':'application/json,charset=UTF-8'
           },
           body: JSON.stringify(data)
        });

        return await response.json();
    }
    /**
     * 
     * @param {*} data 
     * @returns 
     */
    async postData(data={}, token)
    {
        const response = await fetch(this.baseUrl, {
            method: 'POST',
            headers: {
                'Authorization':'Bearer '+ token,
               'Content-Type':'application/json,charset=UTF-8'
              },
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
    async put(endpoint, data={}, token)
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'PUT',
            headers: {
                'Authorization':'Bearer '+ token,
               'Content-Type':'application/json,charset=UTF-8'
              },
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
    async patch(endpoint, data={}, token)
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'PATCH',
            headers: {
                'Authorization':'Bearer '+ token,
               'Content-Type':'application/json,charset=UTF-8'
              },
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
    async deleteRecords(endpoint, data={}, token)
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'DELETE',
            headers: {
                'Authorization':'Bearer '+ token,
               'Content-Type':'application/json,charset=UTF-8'
              },
            body: JSON.stringify(data)
         });
         
         return await response.json();  
    }
  /**
   * 
   * @param {*} endpoint 
   * @returns 
   */
    async deleteRecord(endpoint, token)
    {
        const response = await fetch(`${this.baseUrl}${endpoint}`, {
            method: 'DELETE',
            headers: {
                'Authorization':'Bearer '+ token,
               'Content-Type':'application/json,charset=UTF-8'
              },
         });
 
         return await response.json();  
    }

    async putRecord(endpoint, params = {}, token)
    {
        const url = new URL(endpoint, this.baseUrl);
        
        Object.keys(params).forEach(
            (key)=>
            url.searchParams.append(key, params[key]));
         
            const response = await fetch(url,{
                method: 'PUT',
                headers: {
                    'Authorization':'Bearer '+ token,
                   'Content-Type':'application/json,charset=UTF-8'
                  },
            });
            
            return await response.json();
    }

    async instantPost(endpoint, params={}, token)
    {
        const url = new URL(endpoint, this.baseUrl);
        Object.keys(params).forEach(
            (key)=>
            url.searchParams.append(key, params[key]));
            
         
            const response = await fetch(url,{
                method: 'POST', headers: {
                'Authorization':'Bearer '+ token,
               'Content-Type':'application/json,charset=UTF-8'
              },});
            
            return await response.json();
    }
}
