<template>
  <section class="content overflow-x-hidden overflow-y-auto h-100 m-0 p-4">
    <article class="card shadow-lg mx-auto w-100">
      <div class="card-header bg-primary text-light">
        <h5 class="fw-bold mb-0">
          Cookies Policy
        </h5>
      </div>
      <div class="card-body">
        <p class=" text-muted text-end mb-3">
          <small><strong>Last updated:</strong> November 30, 2026</small>
        </p>
        <p>
          This Cookies Policy explains how <strong>{{ getHost }}</strong> uses cookies and similar technologies to recognize users 
          when they visit this website at <strong>{{ getHost }}</strong> ("Website"). 
          It explains what these technologies are and why they are used, as well as users' rights to control the use of them.
        </p>
        <h5 class="fw-bold">
          What are Cookies?
        </h5>
        <p>
          Cookies are small data files that are placed on your computer or mobile device when you visit a website. 
          Cookies are widely used by website owners to make their websites work or to work more efficiently, as well as to provide reporting information.
        </p>
        <h5 class="fw-bold">
          Types of Cookies Used
        </h5>
        <p>This website uses the following types of cookies:</p>
        <div class="bg-white p-3 rounded border mb-3">
          <h6>
            1. Essential Cookies
          </h6>
          <p class="mb-0">
            These cookies are necessary for this website to work and do not track users. 
            The <strong>cc_cookie</strong> cookie stores the cookie preferences for 6 months, 
            and the browser local storage keeps the selected theme and language.
          </p>
        </div>
        <div class="bg-white p-3 rounded border mb-3">
          <h6>
            2. Analytics Cookies
          </h6>
          <p class="mb-0">
            Google Analytics is used to collect information about how this website is used, such as which sections are opened. 
            Google Analytics is only loaded, and its cookies (<strong>_ga</strong> and <strong>_ga_*</strong>, 2 years) are only set, 
            after the analytics cookies are accepted. If they are rejected or the consent is withdrawn, Google Analytics is disabled and these cookies are deleted.
          </p>
        </div>
        <div class="bg-white p-3 rounded border mb-3">
          <h6>
            3. Security Cookies
          </h6>
          <p class="mb-0">
            reCAPTCHA v3 is used to protect the contact form from spam and abuse. 
            It is only loaded when the contact form is opened, and Google may then set cookies and collect data to tell humans and bots apart. 
            The Google
            <a
              href="https://policies.google.com/privacy"
              target="_blank"
              rel="noopener noreferrer"
            >Privacy Policy</a>
            and
            <a
              href="https://policies.google.com/terms"
              target="_blank"
              rel="noopener noreferrer"
            >Terms of Service</a>
            apply.
          </p>
        </div>
        <h5 class="fw-bold">
          Managing Cookies
        </h5>
        <p>
          Users have the right to accept or reject cookies. Cookie preferences can be changed or the consent withdrawn at any time 
          from the cookie icon in the taskbar. Cookies can also be deleted from the browser settings.
        </p>
        <h5 class="fw-bold">
          Changes to This Cookies Policy
        </h5>
        <p>
          This Cookies Policy may be updated from time to time to reflect changes to the cookies used or for other operational, legal, or regulatory reasons. 
          Please revisit this Cookies Policy regularly to stay informed about the use of cookies.
        </p>
        <h5 class="fw-bold">
          Contact Information
        </h5>
        <p class="mb-0">
          If there are any questions about the use of cookies or other technologies, please email at <a href="mailto:info@xiaojl.dev">info@xiaojl.dev</a>. 
          How personal data is processed is explained in the <a href="#privacy">Privacy Policy</a>.
        </p>
      </div>
    </article>
  </section>
</template>

<script>
import Component from 'vue-class-component';
import Program from '@programs/Program';
import IconCookies from '@assets/icons/cookies.png';

@Component({
  name: 'CookiesPolicy',
  props: {
    id: {
      type: String,
      required: true
    }
  },
  computed: {
    getHost() {
      return window.location.hostname;
    }
  },
  watch: {
    '$i18n.locale'() {
      this.title = this.$t ? this.$t('cookiesPolicy.title') : 'Cookies Policy';
    }
  },
  mounted() {
    this.init();
  },
  methods: {
    init() { }
  }
})
export default class CookiesPolicy extends Program {
  created() {
    this.titleKey = 'cookiesPolicy.title';
    this.title = this.$t ? this.$t('cookiesPolicy.title') : 'Cookies Policy';
    this.widthDefault = 400;
    this.heightDefault = 600;
    this.maximizedDefault = true;
    this.xDefault = this.$widthScreenContent / 2 - this.widthDefault / 2;
    this.yDefault = this.$heightScreenContent / 2 - this.heightDefault / 2;
    this.iconSrc = IconCookies;
    this.window = null;
  }
}
</script>

<style lang="scss" scoped>
.content>article {
  max-width: 600px;
}
</style>
