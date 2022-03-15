<template>

  <div class="modal fade" id="newsletterModalCenter" tabindex="-1" role="dialog"
       aria-labelledby="newsletterModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="newsletterModalLongTitle">Newsletter</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Zamknij">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form>
            <div class="form-group">
              <label for="email" class="col-form-label">Zapisz się do newslettera:</label>
              <input type="email" v-model="email" placeholder="Twój adres e-mail" class="form-control "
                     v-bind:class="{ 'is-invalid': hasErrors }" id="email">
              <div v-if="hasErrors" class="invalid-feedback" v-html="errorContent"></div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" v-on:click="submitForm()" class="btn btn-primary">Zapisz się!</button>
          <button type="button" data-dismiss="modal" class="btn btn-secondary">Nie, dziękuję</button>
        </div>
      </div>
    </div>
  </div>


</template>

<script>

export default {

  data() {
    return {
      email: "kuba.sikorski@gmail.com",
      isModalVisible: false,
      hasErrors: false,
      errorContent: ""
    }
  },

  components: {},
  mounted() {
    document.addEventListener('DOMContentLoaded', function () {
      $('#newsletterModalCenter').modal('show');
      $('#newsletterModalCenter').on('hidden.bs.modal', function (e) {
        alert(1);
      })
    });
  },

  methods: {
    submitForm() {
      axios.post('/newsletter', {
        email: this.email
      })
          .then(response => {
            // console.log(response.data.AddContactResult);
          })
          .catch(error => {
            this.hasErrors = true;
            if(error.response.status == 422){
              this.errorContent = error.response.data.errors.email[0];
            }
            if(error.response.status == 400){
              this.errorContent = error.response.data.Description;
            }

            // this.errorContent = response.data.errors.email;
          });
    },
    closeModal() {
      $('#newsletterModalCenter').modal('hide');
    }
  },
}
</script>
