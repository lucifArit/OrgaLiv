async function updateRequestStatus(
  requestId,
  organId,
  status
) {

  try {

    // =========================================
    // UPDATE REQUEST STATUS
    // =========================================

    const result =
      await DB.updateRequest({

        request_id:
          requestId,

        status:
          status

      });


    // =========================================
    // CHECK REQUEST UPDATE
    // =========================================

    if (!result.success) {

      alert(
        result.message ||
        'Failed to update recipient request.'
      );

      console.error(
        'Request Update Error:',
        result
      );

      return;
    }


    // =========================================
    // ACCEPT
    // =========================================

    if (status === 'approved') {

      const organResult =
        await DB.bookOrgan({

          organ_id:
            organId

        });


      if (!organResult.success) {

        alert(
          'Request approved, but organ could not be booked.'
        );

        console.error(
          'Book Organ Error:',
          organResult
        );

        return;
      }

    }


    // =========================================
    // REJECT
    // =========================================

    if (status === 'rejected') {

      // Get the organ details first
      const organResult =
        await DB.getOrganById(
          organId
        );


      if (
        !organResult ||
        !organResult.success ||
        !organResult.organ
      ) {

        alert(
          'Request rejected, but organ details could not be found.'
        );

        console.error(
          'Get Organ Error:',
          organResult
        );

        return;
      }


      const organ =
        organResult.organ;


      // Return organ to AVAILABLE status
      const updateOrganResult =
        await DB.updateOrgan(

          organId,

          {

            type:
              organ.type,

            blood_group:
              organ.blood_group,

            donor_age:
              organ.donor_age,

            details:
              organ.details,

            viability:
              organ.viability,

            status:
              'available'

          }

        );


      if (!updateOrganResult.success) {

        alert(
          'Request rejected, but organ could not be returned to available status.'
        );

        console.error(
          'Update Organ Error:',
          updateOrganResult
        );

        return;
      }

    }


    // =========================================
    // SUCCESS MESSAGE
    // =========================================

    if (status === 'approved') {

      alert(
        'Recipient request accepted successfully.'
      );

    }

    else if (status === 'rejected') {

      alert(
        'Recipient request rejected. Organ is now available again.'
      );

    }

    else {

      alert(
        'Request updated successfully.'
      );

    }


    // =========================================
    // REFRESH
    // =========================================

    await showRecipientRequests();


  } catch (error) {

    console.error(
      'Recipient Request Status Error:',
      error
    );

    alert(
      'Failed to update recipient request.'
    );

  }

}