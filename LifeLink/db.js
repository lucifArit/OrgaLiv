// db.js — OrgaLiv MySQL Version

const DB = (() => {

    // =========================================
    // API BASE PATH
    // =========================================

    const API_BASE = 'api';


    // =========================================
    // COMMON FETCH FUNCTION
    // =========================================

    async function apiRequest(
        endpoint,
        method = 'GET',
        data = null
    ) {

        const options = {

            method,

            headers: {
                'Content-Type': 'application/json'
            }
        };


        // SEND BODY DATA

        if (data) {

            options.body =
                JSON.stringify(data);
        }


        try {

            const response = await fetch(

                `${API_BASE}/${endpoint}`,

                options
            );


                const text =
                    await response.text();

                console.log(text);

                const result =
                    JSON.parse(text);
            return result;

        }

        catch (error) {

            console.error(
                'API Error:',
                error
            );

            return {

                success: false,

                error:
                    'Server connection failed'
            };
        }
    }


    // =========================================
    // AUTH
    // =========================================

    async function register(userData) {

        return await apiRequest(

            'auth/registerUser.php',

            'POST',

            userData
        );
    }


    async function registerHospital(data) {

        return await apiRequest(
            'auth/registerHospital.php',
            'POST',
            data
        );

    }

    async function login(email, password) {

        const result =
            await apiRequest(

                'auth/login.php',

                'POST',

                {
                    email,
                    password
                }
            );


        // SAVE SESSION

        if (

            result.success &&
            result.user

        ) {

            localStorage.setItem(

                'lifelink_current_user',

                JSON.stringify(
                    result.user
                )
            );
        }

        return result;
    }


    function logout() {

        localStorage.removeItem(
            'lifelink_current_user'
        );
    }


    function getCurrentUser() {

        try {

            return JSON.parse(

                localStorage.getItem(
                    'lifelink_current_user'
                )
            );

        }

        catch {

            return null;
        }
    }


    // =========================================
    // HOSPITALS
    // =========================================

    async function getHospitals(city = '') {

        return await apiRequest(

            city

                ? `hospitals/getHospitals.php?city=${city}`

                : 'hospitals/getHospitals.php'
        );
    }


    async function getHospitalById(id) {

        return await apiRequest(

            `hospitals/getHospitalById.php?id=${id}`
        );
    }


    async function updateHospital(data) {

        return await apiRequest(

            'hospitals/updateHospital.php',

            'POST',

            data
        );
    }


    // =========================================
    // DONORS
    // =========================================

    async function getDonors(filters = {}) {

        const query =

            new URLSearchParams(
                filters
            ).toString();


        return await apiRequest(

            `donors/getDonors.php?${query}`
        );
    }


    async function addDonor(data) {

        return await apiRequest(

            'donors/addDonor.php',

            'POST',

            data
        );
    }


    async function updateDonor(id, data) {

        return await apiRequest(

            'donors/updateDonor.php',

            'POST',

            {
                id,
                ...data
            }
        );
    }


    async function getDonorByUserId(userId) {

        return await apiRequest(

            `donors/getDonorByUserId.php?user_id=${userId}`
        );
    }


    // =========================================
    // ORGANS
    // =========================================

    async function getOrgans(filters = {}) {

        const query =

            new URLSearchParams(
                filters
            ).toString();


        return await apiRequest(

            `organs/getOrgans.php?${query}`
        );
    }


    async function addOrgan(data) {

        return await apiRequest(

            'organs/addOrgan.php',

            'POST',

            data
        );
    }


    async function updateOrgan(id, data) {

        return await apiRequest(

            'organs/updateOrgan.php',

            'POST',

            {
                id,
                ...data
            }
        );
    }


    async function getOrganById(id) {

        return await apiRequest(

            `organs/getOrganById.php?id=${id}`
        );
    }


    // =========================================
    // REQUESTS
    // =========================================

    async function getRequests(hospitalId = null) {

        let endpoint =
            'requests/getRequests.php';


        // OPTIONAL HOSPITAL FILTER

        if (hospitalId) {

            endpoint +=
                `?hospital_id=${hospitalId}`;
        }


        return await apiRequest(endpoint);
    }

    async function addRequest(data) {

        console.log(
            "Sending Request Data:",
            data
        );

        const result = await apiRequest(

            'requests/addRequest.php',

            'POST',

            data
        );

        console.log(
            "Request API Response:",
            result
        );

        return result;
    }


   async function updateRequest(data) {

    return await apiRequest(

        'requests/updateRequest.php',

        'POST',

        data
    );
}


    // =========================================
    // APPOINTMENTS
    // =========================================


    
    async function getAppointments(filters = {}) {

        const query =

            new URLSearchParams(
                filters
            ).toString();


        return await apiRequest(

            `appointments/getAppointments.php?${query}`
        );
    }


    async function addAppointment(data) {

        return await apiRequest(

            'appointments/addAppointment.php',

            'POST',

            data
        );
    }


    // =========================================
    // NOTIFICATIONS
    // =========================================

    async function getNotifications(hospitalId) {

        return await apiRequest(

            `notifications/getNotifications.php?hospitalId=${hospitalId}`
        );
    }


    async function markNotificationsRead(hospitalId) {

        return await apiRequest(

            'notifications/markRead.php',

            'POST',

            {
                hospitalId
            }
        );
    }

    
    // =========================================
    // BOOK ORGAN
    // =========================================

async function bookOrgan(data) {

    return await apiRequest(

        'organs/bookOrgan.php',

        'POST',

        data
    );
}


    // =========================================
    // transplanted ORGAN
    // =========================================

async function markTransplanted(data) {

    return await apiRequest(

        'organs/markTransplanted.php',

        'POST',

        data
    );
}

async function getUserNotifications(

  userId

) {

    return await apiRequest(

        `notification/getUserNotifications.php?user_id=${userId}`
    );
}

async function markUserNotificationsRead(userId) {

    return await apiRequest(

        'notification/markUserNotificationsRead.php',

        'POST',

        {
            user_id: userId
        }
    );
}


async function getPendingPopup(

    type,

    id

){

    return await apiRequest(

        `notification/getPendingPopup.php?type=${type}&id=${id}`
    );
}

async function markPopupShown(

    notificationId

){

    return await apiRequest(

        'notification/markPopupShown.php',

        'POST',

        {
            notification_id:
            notificationId
        }
    );
}

    // =========================================
    // EXPORT
    // =========================================

    return {

        // AUTH
        register,
        registerHospital,
        login,
        logout,
        getCurrentUser,

        // HOSPITALS
        getHospitals,
        getHospitalById,
        updateHospital,

        // DONORS
        getDonors,
        addDonor,
        updateDonor,
        getDonorByUserId,
        

        // ORGANS
        getOrgans,
        addOrgan,
        updateOrgan,
        getOrganById,
        bookOrgan,
        markTransplanted,

        // REQUESTS
        getRequests,
        addRequest,
        updateRequest,

        // APPOINTMENTS
        getAppointments,
        addAppointment,

        // NOTIFICATIONS
        getNotifications,
        getUserNotifications,
        markNotificationsRead,  
        markUserNotificationsRead,
        getPendingPopup,
        markPopupShown
    };

})();