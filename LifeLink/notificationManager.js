// =========================================
// GLOBAL NOTIFICATION CHECKER
// =========================================

async function checkGlobalNotifications() {

    const currentUser =

        DB.getCurrentUser();

    if (!currentUser) {

        return;
    }


    const result =

        await DB.getPendingPopup(

            currentUser.type,

            currentUser.id
        );


    if (

        !result.success ||

        !result.notification

    ) {

        return;
    }


    const notification =

        result.notification;


    alert(

        notification.message
    );


    await DB.markPopupShown(

        notification.id
    );
}