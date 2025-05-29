<script setup>
import NewsItem from '../components/molecules/NewsItem.vue';

const props = defineProps({
  newsitems: Array
})

</script>

<template>
    <Head title="Nieuws"/>
    <section class="heading">
        <h1>Welkom op <span class="visually-hidden">Eduscope!</span></h1>
        <img src="../../img/eduscope.png" alt="Eduscope logo">
        <p>Hier lees je waar we mee bezig zijn: actuele ontwikkelingen, inspirerende projecten, scherpe opinies en verhalen die er toe doen. Een plek voor wie wil weten, denken, delen. </p>
    </section>
    <section class="featured">
      <h2>In de kijker</h2>
      <article class="featured-item">
        <figure><img src="https://jecrcuniversity.edu.in/wp-content/uploads/2023/02/7-THINGS-TO-MAKE-STUDENTS-LIFE-EASIER-1536x864.jpg.webp" alt="newsitem.img_alt"></figure>
        <div class="featured-content">
          <Link href="'/' + newsitem.id">
            <h3 v-ellipsis="{ length: 70, symbol: '...' }" >Lorem, ipsum dolor sit amet consectetur adipisicing elit. Consequuntur, earum.</h3>
          </Link>
        </div>
      </article>
    </section>
    <section class="recent">
      <h2>Zojuist binnen</h2>
      <ul v-if="newsitems">
        <NewsItem v-for="newsitem in newsitems" :key="newsitem.id" :newsitem="newsitem">
        </NewsItem>
      </ul>
      <span v-else>Er is nog niets gepubliceerd, kom later nog eens terug</span>
    </section>
</template>

<style lang="scss" scoped>
    img {
      width: 100%;
    }

	.heading {
      padding: 2.5rem 0;
      text-align: center;
      margin: 0 auto;
      max-width: 35rem;
        h1 {
          display: flex;
          flex-direction: column;
          font-size: clamp(1.7rem, 5vw, 2.1rem);
        }

        img {
          max-width: 20rem;
          height: auto;
        }
	}

  h2 {
    font-size: clamp(1.5rem, 6vw, 2rem);
    font-weight: 400;
    margin-bottom: 1.5rem;
  }

  section.featured {
    max-width: 35rem;
    margin: 1rem auto;
    padding: 2rem 0;

    h2 {
    width: 100%;
    text-align: center;
  }

  .featured-item {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 3rem;

    .featured-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      background: rgba($color: #bf3c3c, $alpha: .8);
      border-radius: 16px;
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.55);
      position: absolute;
      bottom: 0;
      width: 95%;
      padding: .8rem 1rem;
      margin-bottom: -3rem;
      box-shadow: 0 0 10px 0 rgba($color: #000000, $alpha: .3);

      h3 {
        font-size: clamp(1rem, 5vw, 1.5rem);
        font-weight: 500;
        color: var(--color-text-white);
      }
    }
  }
  }

  section:not(.heading, .featured) {
    margin: 2rem 0;
    padding: 1rem 0;

    ul {
      display: flex;
      flex-direction: column;
      flex-wrap: wrap;
      gap: 2rem;
    }
  }
</style>
