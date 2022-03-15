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
          <form v-if="!isCompleted">
            <div class="form-group">
              <label for="email" class="col-form-label">Zapisz się do naszego newslettera:</label>
              <newsletter-form v-model="email" :hasErrors="hasErrors" :errorContent="errorContent"></newsletter-form>
            </div>
          </form>
          <div v-else>
            <h3>Dziękujemy!</h3>
            <p>Twój adres został zapisany do naszego newslettera!</p>
          </div>
        </div>
        <div class="modal-footer" v-if="!isCompleted">
          <button type="button" v-on:click="submitForm()" class="btn btn-primary">Zapisz się!</button>
          <button type="button" data-dismiss="modal" class="btn btn-secondary">Nie, dziękuję</button>
        </div>
        <div class="modal-footer" v-else>
          <button type="button" data-dismiss="modal" class="btn btn-secondary">Zamknij okno</button>
        </div>
      </div>
    </div>
  </div>


</template>

<script>
import NewsletterForm from "./newsletter-form"

export default {
  name: "Newsletter",
  data() {
    return {
      email: "kuba.sikorski@gmail.com",
      isModalVisible: false,
      hasErrors: false,
      isCompleted: false,
      errorContent: ""
    }
  },

  components: {
    NewsletterForm
  },
  mounted() {
    var storageStatus = localStorage.getItem('newsletterModalStatus');
    if (!storageStatus) {
      document.addEventListener('DOMContentLoaded', function () {
        $('#newsletterModalCenter').modal('show');
        this.isCompleted = false;
        $('#newsletterModalCenter').on('hidden.bs.modal', function (e) {
          localStorage.setItem('newsletterModalStatus', 'closed');
        })
      });
    }
  },

  methods: {
    submitForm() {
      axios.post('/newsletter', {
        email: this.email
      }).then(response => {
        this.isCompleted = true;
        localStorage.setItem('newsletterModalStatus', 'completed');
      }).catch(error => {
        this.hasErrors = true;
        this.isCompleted = false;
        if (error.response.status == 422) {
          this.errorContent = error.response.data.errors.email[0];
        }
        if (error.response.status == 400) {
          this.errorContent = error.response.data.Description;
        }
      });
    },
    closeModal() {
      $('#newsletterModalCenter').modal('hide');
    }
  },
}
</script>
