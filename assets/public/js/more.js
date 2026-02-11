;(function($){
    'use strict';

    $(document).ready(function(){

        // Log PHP localized data for debugging
        console.log('Site Data:', sitedata);
        console.log('More Data:', moredata);
        console.log('Translations:', translations);

        // Example usage (replace alert with DOM insertion or other logic in production)
        alert(`Site: ${sitedata.name}\nURL: ${sitedata.url}`);
        alert(`More: ${moredata.name}\nURL: ${moredata.url}`);
        alert(`Greeting: ${translations.greetings}`);

        // Example: dynamically add greetings to a div
        // $('#my-div').text(translations.greetings);
    });

})(jQuery);
