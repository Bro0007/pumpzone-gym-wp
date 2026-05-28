<?php get_header(); ?>

<main>
        <section id="intro">
            <div class="background"></div>
            <h1>Feel the Pump</h1>
            <p>Start building your dream body with us!</p>
            <a href="#pricing" class="join-btn">Join now</a>
        </section>

        <section id="pricing">
            <div id="prices">
                <h2>Membership</h2>
                <div id="base">
                    <h3>Base</h3>
                    <p>30$</p>
                    <ul>
                        <li>24/7 gym access</li>
                        <li>Full access to all training zones</li>
                    </ul>
                </div>
                <div id="plus">
                    <h3>Plus</h3>
                    <p>45$</p>
                    <ul>
                        <li>24/7 gym access</li>
                        <li>1 free personal training session / month</li>
                        <li>3 free group training sessions / month</li>
                    </ul>
                </div>
                <div id="elite">
                    <h3>Elite</h3>
                    <p>60$</p>
                    <ul>
                        <li>24/7 gym access</li>
                        <li>3 free personal training sessions / month</li>
                        <li>Unlimited group training sessions / month</li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="about">
            <div class="about">
            <h2>About us</h2>
            <p>Pump Zone is a modern gym designed for strength training, fitness, and martial arts.
                 It offers a space for beginners and advanced athletes.</p>    
            </div>
        </section>

        <section id="facilities">
            <div class="facilities">
            <h2>Facilities</h2>
            <ul>
                <li>Large free weights area</li>
                <li>Machine zone</li>
                <li>Fitness area</li>
                <li>Combat zone</li>
                <li>Parking available</li>
                <li>Spacious locker rooms</li>
            </ul>    
            </div>
        </section>

        <section id="activities">
            <h2>Activities</h2>
            <table>
                <tr>
                    <th>Day </th>
                    <th>Activity</th>
                    <th>Time</th>
                </tr>
                <tr>
                    <td>Monday</td>
                    <td>Fitness</td>
                    <td>17:00 - 18:00</td>
                </tr>
                <tr>
                    <td>Tuesday</td>
                    <td>MMA Training</td>
                    <td>18:00 - 20:00</td>
                </tr>
                <tr>
                    <td>Wednesday</td>
                    <td>Fitness</td>
                    <td>17:00 - 18:00</td>
                </tr>
                <tr>
                    <td>Thursday</td>
                    <td>MMA Training</td>
                    <td>18:00 - 20:00</td>
                </tr>
                <tr>
                    <td>Friday</td>
                    <td>Fitness</td>
                    <td>17:00 - 18:00</td>
                </tr>
                <tr>
                    <td>Saturday</td>
                    <td>MMA Training</td>
                    <td>12:00 - 14:00</td>
                </tr>
                <tr>
                    <td>Sunday</td>
                    <td>Stretching</td>
                    <td>11:00 - 12:00</td>
                </tr>
            </table>
        </section>

        <section id="contact">
            <h2>Contact</h2>
            <label for="name">Name</label>
            <input id="name" type="text" placeholder="Your name">
            <label for="email">Email</label>
            <input id="email" type="email" placeholder="Your email">
            <label for="message">Message</label>
            <textarea id="message" placeholder="Your message"></textarea>
            <button id="sent">Send</button>
        </section>
    </main>

<?php get_footer(); ?>